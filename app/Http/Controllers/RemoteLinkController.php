<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\BankBridgeException;
use App\Http\Requests\Remote\PairCodeRequest;
use App\Http\Requests\Remote\PairCredentialsRequest;
use App\Http\Requests\Remote\RegisterRemoteRequest;
use App\Support\BankSonicBridge;
use App\Support\SonicZkState;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Handles pairing, onboarding, biometrics, and live remote commands between soniczk and Bank SONIC-ZK.
 */
final class RemoteLinkController extends Controller
{
    public function pairWithCode(
        PairCodeRequest $request,
        BankSonicBridge $bridge,
    ): RedirectResponse|JsonResponse {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();
        $validated = $request->validated();
        $remoteCode = filled($validated['remote_code'] ?? null)
            ? strtoupper(trim((string) $validated['remote_code']))
            : $state['remote_code'];

        try {
            $paired = $bridge->pairWithCode(
                code: (string) $validated['pairing_code'],
                remoteCode: $remoteCode,
            );
        } catch (BankBridgeException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
            }

            return back()->with('error', $exception->getMessage());
        }

        $manager->setBankConnection($paired['token'], $paired['snapshot']);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'redirect' => route('app.ready'),
                'state' => $manager->all(),
            ]);
        }

        return redirect()
            ->route('app.ready')
            ->with('status', 'Remote paired with Bank SONIC-ZK.');
    }

    public function pairWithCredentials(
        PairCredentialsRequest $request,
        BankSonicBridge $bridge,
    ): RedirectResponse {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();
        $validated = $request->validated();
        $remoteCode = filled($validated['remote_code'] ?? null)
            ? strtoupper(trim((string) $validated['remote_code']))
            : $state['remote_code'];

        try {
            $paired = $bridge->pairWithCredentials(
                email: (string) $validated['email'],
                password: (string) $validated['password'],
                remoteCode: $remoteCode,
            );
        } catch (BankBridgeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $manager->setBankConnection($paired['token'], $paired['snapshot']);

        return redirect()
            ->route('app.ready')
            ->with('status', 'Remote linked to Bank SONIC-ZK.');
    }

    public function quickLogin(Request $request, BankSonicBridge $bridge): RedirectResponse
    {
        $validated = $request->validate([
            'account' => ['required', 'string', Rule::in(array_keys(BankSonicBridge::QUICK_TEST_ACCOUNTS))],
            'remote_code' => ['nullable', 'string', 'max:24'],
        ]);

        $manager = new SonicZkState($request->session());
        $state = $manager->all();
        $accountKey = (string) $validated['account'];
        $account = BankSonicBridge::QUICK_TEST_ACCOUNTS[$accountKey];
        $remoteCode = filled($validated['remote_code'] ?? null)
            ? strtoupper(trim((string) $validated['remote_code']))
            : $state['remote_code'];

        if ($state['bank_token'] !== null) {
            $bridge->disconnect($state['bank_token']);
        }

        try {
            $paired = $bridge->pairWithCredentials(
                email: $account['email'],
                password: $account['password'],
                deviceName: 'SONIC-ZK Quick Remote',
                remoteCode: $remoteCode,
            );
        } catch (BankBridgeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $manager->setSelectedRecipientIndex(0);
        $manager->setActiveBankTransfer(null);
        $manager->setBankConnection($paired['token'], $paired['snapshot']);

        return redirect()
            ->route('app.ready')
            ->with('status', "Quick login active: {$account['name']} ({$account['customer_code']}) · PIN {$account['pin']}.");
    }

    public function register(
        RegisterRemoteRequest $request,
        BankSonicBridge $bridge,
    ): RedirectResponse|JsonResponse {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();
        $validated = $request->validated();

        $payload = array_filter([
            'name' => trim((string) $validated['name']),
            'email' => filled($validated['email'] ?? null) ? strtolower(trim((string) $validated['email'])) : null,
            'pin' => (string) $validated['pin'],
            'password' => filled($validated['password'] ?? null) ? (string) $validated['password'] : null,
            'remote_code' => filled($validated['remote_code'] ?? null)
                ? strtoupper(trim((string) $validated['remote_code']))
                : $state['remote_code'],
            'device_name' => 'SONIC-ZK Remote ('.$state['remote_code'].')',
            'fingerprint_credential_id' => filled($validated['fingerprint_credential_id'] ?? null)
                ? trim((string) $validated['fingerprint_credential_id'])
                : null,
            'fingerprint_public_key' => filled($validated['fingerprint_public_key'] ?? null)
                ? trim((string) $validated['fingerprint_public_key'])
                : null,
            'fingerprint_device_label' => filled($validated['fingerprint_device_label'] ?? null)
                ? trim((string) $validated['fingerprint_device_label'])
                : null,
        ], static fn (mixed $v): bool => $v !== null);

        try {
            $registered = $bridge->registerRemote($payload);
        } catch (BankBridgeException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
            }

            return back()
                ->withInput($request->except(['pin', 'password']))
                ->withErrors(['name' => $exception->getMessage()])
                ->with('error', $exception->getMessage());
        }

        $manager->setBankConnection($registered['token'], $registered['snapshot']);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'redirect' => route('app.ready'),
                'state' => $manager->all(),
            ]);
        }

        return redirect()
            ->route('app.ready')
            ->with('status', 'Account registered and paired with this SONIC-ZK Remote.');
    }

    public function biometricsChallenge(Request $request, BankSonicBridge $bridge): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['nullable', 'email'],
            'remote_code' => ['nullable', 'string', 'max:24'],
        ]);

        $manager = new SonicZkState($request->session());
        $state = $manager->all();
        $remoteCode = filled($validated['remote_code'] ?? null)
            ? strtoupper(trim((string) $validated['remote_code']))
            : $state['remote_code'];

        try {
            $challenge = $bridge->biometricsChallenge(
                email: filled($validated['email'] ?? null) ? (string) $validated['email'] : null,
                remoteCode: $remoteCode,
            );

            return response()->json($challenge);
        } catch (BankBridgeException $exception) {
            return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
        }
    }

    public function biometricsVerify(Request $request, BankSonicBridge $bridge): JsonResponse
    {
        $validated = $request->validate([
            'challenge' => ['required', 'string'],
            'credential_id' => ['required', 'string'],
            'client_data_json' => ['required', 'string'],
            'authenticator_data' => ['required', 'string'],
            'signature' => ['required', 'string'],
            'remote_code' => ['nullable', 'string', 'max:24'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        try {
            $verified = $bridge->biometricsVerify([
                'challenge' => (string) $validated['challenge'],
                'credential_id' => (string) $validated['credential_id'],
                'client_data_json' => (string) $validated['client_data_json'],
                'authenticator_data' => (string) $validated['authenticator_data'],
                'signature' => (string) $validated['signature'],
                'remote_code' => filled($validated['remote_code'] ?? null)
                    ? strtoupper(trim((string) $validated['remote_code']))
                    : $state['remote_code'],
                'device_name' => filled($validated['device_name'] ?? null)
                    ? trim((string) $validated['device_name'])
                    : 'SONIC-ZK Biometric Remote',
            ]);
        } catch (BankBridgeException $exception) {
            return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
        }

        $manager->setBankConnection($verified['token'], $verified['snapshot']);

        return response()->json([
            'ok' => true,
            'redirect' => route('app.ready'),
            'state' => $manager->all(),
        ]);
    }

    public function biometricsEnroll(Request $request, BankSonicBridge $bridge): JsonResponse
    {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return response()->json(['message' => 'Pair the remote with Bank SONIC-ZK first.'], 401);
        }

        $validated = $request->validate([
            'credential_id' => ['required', 'string', 'max:1024'],
            'public_key' => ['required', 'string', 'max:4096'],
            'device_label' => ['nullable', 'string', 'max:80'],
        ]);

        try {
            $result = $bridge->biometricsEnroll($state['bank_token'], $validated);
            $manager->updateBankSnapshot($result['snapshot']);

            return response()->json([
                'ok' => true,
                'enrolled' => $result['enrolled'],
                'state' => $manager->all(),
            ]);
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
        }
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
            'action' => ['required', 'string', 'in:left,center,right,toggle_privacy_shield,mode,prev_recipient,next_recipient,reset_atm'],
            'mode' => ['nullable', 'string', 'in:transfer,authorize'],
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
                'left', 'center', 'right', 'toggle_privacy_shield', 'reset_atm' => $action,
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

    public function openBank(Request $request, BankSonicBridge $bridge): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'target' => ['nullable', 'string', 'in:dashboard,transfers,accounts,transactions,remote'],
        ]);

        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Pair or sign in with the remote first.'], 401);
            }

            return redirect()
                ->route('app.ready')
                ->with('error', 'Please connect your remote before opening Bank SONIC-ZK.');
        }

        $target = (string) ($validated['target'] ?? 'dashboard');

        try {
            $handoff = $bridge->issueWebHandoff($state['bank_token'], $target);
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], $exception->statusCode);
            }

            return back()->with('error', $exception->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'url' => $handoff['url'],
                'target' => $handoff['target'],
                'expires_in_seconds' => $handoff['expires_in_seconds'],
            ]);
        }

        return redirect()->away($handoff['url']);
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
