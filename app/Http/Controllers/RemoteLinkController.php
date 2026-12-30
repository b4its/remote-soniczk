<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\BankBridgeException;
use App\Http\Requests\Remote\PairCodeRequest;
use App\Http\Requests\Remote\PairCredentialsRequest;
use App\Support\BankSonicBridge;
use App\Support\SonicZkState;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handles pairing and live remote commands between the soniczk remote and Bank SONIC-ZK.
 */
final class RemoteLinkController extends Controller
{
    public function pairWithCode(
        PairCodeRequest $request,
        BankSonicBridge $bridge,
    ): RedirectResponse {
        $manager = new SonicZkState($request->session());

        try {
            $paired = $bridge->pairWithCode((string) $request->validated()['pairing_code']);
        } catch (BankBridgeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $manager->setBankConnection($paired['token'], $paired['snapshot']);

        return redirect()
            ->route('app.ready')
            ->with('status', 'Remote paired with Bank SONIC-ZK.');
    }

    public function pairWithCredentials(
        PairCredentialsRequest $request,
        BankSonicBridge $bridge,
    ): RedirectResponse {
        $manager = new SonicZkState($request->session());
        $validated = $request->validated();

        try {
            $paired = $bridge->pairWithCredentials(
                (string) $validated['email'],
                (string) $validated['password'],
            );
        } catch (BankBridgeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $manager->setBankConnection($paired['token'], $paired['snapshot']);

        return redirect()
            ->route('app.ready')
            ->with('status', 'Remote linked to Bank SONIC-ZK.');
    }

    public function snapshot(Request $request, BankSonicBridge $bridge): JsonResponse
    {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return response()->json(['linked' => false], 401);
        }

        try {
            $snapshot = $bridge->snapshot($state['bank_token']);
            $manager->updateBankSnapshot($snapshot);

            return response()->json([
                'linked' => true,
                'snapshot' => $snapshot,
                'state' => $manager->all(),
            ]);
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return response()->json([
                'linked' => false,
                'message' => $exception->getMessage(),
            ], $exception->statusCode);
        }
    }

    public function command(Request $request, BankSonicBridge $bridge): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:left,center,right,toggle_privacy_shield,mode,prev_recipient,next_recipient'],
            'mode' => ['nullable', 'string', 'in:transfer,authorize,qr'],
        ]);

        $manager = new SonicZkState($request->session());
        $state = $manager->all();
        $action = (string) $validated['action'];

        if (in_array($action, ['left', 'center', 'right'], true)) {
            $manager->selectZone($action);
        } elseif ($action === 'mode' && filled($validated['mode'] ?? null)) {
            $manager->setRemoteMode((string) $validated['mode']);
        } elseif ($action === 'prev_recipient' || $action === 'next_recipient') {
            $recipients = $state['bank_snapshot']['recipients'] ?? [];
            $count = is_array($recipients) ? count($recipients) : 0;
            if ($count > 0) {
                $current = $state['selected_recipient_index'] % $count;
                $next = $action === 'next_recipient'
                    ? ($current + 1) % $count
                    : ($current - 1 + $count) % $count;
                $manager->setSelectedRecipientIndex($next);
            }
        }

        if ($state['bank_linked'] && $state['bank_token'] !== null) {
            $bankCommand = match ($action) {
                'left', 'center', 'right', 'toggle_privacy_shield' => $action,
                default => null,
            };

            if ($bankCommand !== null) {
                try {
                    $snapshot = $bridge->sendCommand($state['bank_token'], $bankCommand);
                    $manager->updateBankSnapshot($snapshot);
                } catch (BankBridgeException $exception) {
                    if ($exception->unauthorized) {
                        $manager->clearBankConnection();
                    }

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
                    }

                    return back()->with('error', $exception->getMessage());
                }
            }
        }

        $freshState = $manager->all();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'state' => $freshState,
            ]);
        }

        return back();
    }

    public function issueQrPass(Request $request, BankSonicBridge $bridge): JsonResponse
    {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return response()->json(['message' => 'Pair the remote with Bank SONIC-ZK first.'], 401);
        }

        try {
            $qr = $bridge->issueQrPass($state['bank_token']);

            return response()->json($qr);
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
        }
    }

    public function initiateTransfer(Request $request, BankSonicBridge $bridge): RedirectResponse
    {
        $validated = $request->validate([
            'zone' => ['nullable', 'string', 'in:left,center,right'],
            'amount' => ['nullable', 'integer', 'min:10000', 'max:250000000'],
            'recipient_id' => ['nullable', 'integer'],
            'source_account_id' => ['nullable', 'integer'],
            'note' => ['nullable', 'string', 'max:160'],
        ]);

        $manager = new SonicZkState($request->session());
        if (filled($validated['zone'] ?? null)) {
            $manager->selectZone((string) $validated['zone']);
        }
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return back()->with('error', 'Pair the remote with Bank SONIC-ZK before initiating transfers.');
        }

        $amount = isset($validated['amount'])
            ? (int) $validated['amount']
            : $state['selected_option']['rawAmount'];

        try {
            $result = $bridge->initiateTransfer($state['bank_token'], array_filter([
                'source_account_id' => $validated['source_account_id'] ?? null,
                'recipient_id' => $validated['recipient_id'] ?? null,
                'amount' => $amount,
                'note' => $validated['note'] ?? 'Initiated via SONIC-ZK Remote',
            ], static fn (mixed $v): bool => $v !== null));
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return back()->with('error', $exception->getMessage());
        }

        $manager->updateBankSnapshot($result['snapshot']);
        $manager->setActiveBankTransfer((int) ($result['transfer']['id'] ?? 0));
        $manager->setRemoteMode('authorize');

        return redirect()
            ->route('app.authorization')
            ->with('status', 'Transfer staged on Bank SONIC-ZK. Enter 6-digit PIN to authorize.');
    }

    public function authorizeTransfer(
        Request $request,
        int $transferId,
        BankSonicBridge $bridge,
    ): RedirectResponse {
        $validated = $request->validate([
            'pin' => ['required', 'digits:6'],
        ]);

        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return back()->with('error', 'Remote is not linked to Bank SONIC-ZK.');
        }

        try {
            $result = $bridge->authorizeTransfer($state['bank_token'], $transferId, (string) $validated['pin']);
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return back()->withErrors(['pin' => $exception->getMessage()])->with('error', $exception->getMessage());
        }

        $manager->updateBankSnapshot($result['snapshot']);
        $manager->setActiveBankTransfer(null, $result['transfer']);
        $manager->setRemoteMode('transfer');

        return redirect()
            ->route('app.receipt')
            ->with('status', 'Bank transfer authorized via SONIC-ZK Remote.');
    }

    public function cancelTransfer(
        Request $request,
        int $transferId,
        BankSonicBridge $bridge,
    ): RedirectResponse {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return back()->with('error', 'Remote is not linked to Bank SONIC-ZK.');
        }

        try {
            $result = $bridge->cancelTransfer($state['bank_token'], $transferId);
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return back()->with('error', $exception->getMessage());
        }

        $manager->updateBankSnapshot($result['snapshot']);
        $manager->setActiveBankTransfer(null);
        $manager->setRemoteMode('transfer');

        return redirect()
            ->route('app.ready')
            ->with('status', 'Pending transfer cancelled on Bank SONIC-ZK.');
    }

    public function disconnect(Request $request, BankSonicBridge $bridge): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if ($state['bank_token'] !== null) {
            $bridge->disconnect($state['bank_token']);
        }

        $manager->clearBankConnection();

        return redirect()
            ->route('app.ready')
            ->with('status', 'Remote disconnected from Bank SONIC-ZK.');
    }
}
