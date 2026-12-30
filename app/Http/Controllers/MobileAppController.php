<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\BankBridgeException;
use App\Http\Requests\SelectZoneRequest;
use App\Http\Requests\UpdatePreferencesRequest;
use App\Support\BankSonicBridge;
use App\Support\SonicZkState;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handles the five SONIC-ZK mobile remote application screens and bank bridge transitions.
 */
final class MobileAppController extends Controller
{
    public function ready(Request $request, BankSonicBridge $bridge): View|RedirectResponse
    {
        $manager = new SonicZkState($request->session());

        if ($request->filled('pair')) {
            $code = strtoupper(trim((string) $request->query('pair')));
            $state = $manager->all();

            if ($state['bank_token'] !== null) {
                $bridge->disconnect($state['bank_token']);
            }

            try {
                $paired = $bridge->pairWithCode(
                    code: $code,
                    deviceName: 'SONIC-ZK Linked Remote',
                    remoteCode: $state['remote_code'],
                );
                $manager->setSelectedRecipientIndex(0);
                $manager->setActiveBankTransfer(null);
                $manager->setBankConnection($paired['token'], $paired['snapshot']);

                return redirect()
                    ->route('app.ready')
                    ->with('status', 'Remote paired automatically from Bank SONIC-ZK.');
            } catch (BankBridgeException $exception) {
                return redirect()
                    ->route('app.ready')
                    ->with('error', $exception->getMessage());
            }
        }

        $state = $this->syncLiveSnapshot($manager, $bridge);

        return view('mobile.ready', [
            'state' => $state,
            'bankPublicUrl' => $bridge->publicUrl(),
        ]);
    }

    public function preferences(Request $request, BankSonicBridge $bridge): View
    {
        $manager = new SonicZkState($request->session());
        $state = $this->syncLiveSnapshot($manager, $bridge);

        return view('mobile.preferences', ['state' => $state]);
    }

    public function updatePreferences(UpdatePreferencesRequest $request, BankSonicBridge $bridge): RedirectResponse
    {
        $validated = $request->validated();
        $manager = new SonicZkState($request->session());

        $manager->updatePreferences(
            (string) $validated['auth_method'],
            (string) $validated['spatial_direction'],
            (bool) ($validated['ble_fallback'] ?? false),
            (int) $validated['eyewear_volume'],
            (bool) ($validated['clicker_enabled'] ?? false),
            (int) $validated['clicker_volume'],
        );

        $state = $manager->all();
        if ($state['bank_linked'] && $state['bank_token'] !== null) {
            try {
                $snapshot = $bridge->sendCommand($state['bank_token'], 'update_preferences', [
                    'auth_method' => $state['auth_method'],
                    'spatial_direction' => $state['spatial_direction'],
                    'eyewear_volume' => $state['eyewear_volume'],
                    'clicker_enabled' => $state['clicker_enabled'],
                    'clicker_volume' => $state['clicker_volume'],
                ]);
                $manager->updateBankSnapshot($snapshot);
            } catch (BankBridgeException $exception) {
                if ($exception->unauthorized) {
                    $manager->clearBankConnection();
                }
            }
        }

        return redirect()
            ->route('app.preferences')
            ->with('status', 'Preferences saved.');
    }

    public function session(Request $request, BankSonicBridge $bridge): View
    {
        $manager = new SonicZkState($request->session());
        $state = $this->syncLiveSnapshot($manager, $bridge);

        return view('mobile.session', [
            'state' => $state,
            'bankPublicUrl' => $bridge->publicUrl(),
        ]);
    }

    public function selectZone(SelectZoneRequest $request, BankSonicBridge $bridge): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $manager->selectZone((string) $request->validated()['zone']);
        $state = $manager->all();

        if ($state['bank_linked'] && $state['bank_token'] !== null) {
            $recipients = $state['bank_snapshot']['recipients'] ?? [];
            $selectedRecipient = is_array($recipients) && count($recipients) > 0
                ? $recipients[$state['selected_recipient_index'] % count($recipients)]
                : null;

            if (is_array($selectedRecipient) && isset($selectedRecipient['id'])) {
                try {
                    $result = $bridge->initiateTransfer($state['bank_token'], [
                        'recipient_id' => (int) $selectedRecipient['id'],
                        'amount' => $state['selected_option']['rawAmount'],
                        'note' => "Remote {$state['selected_option']['directionLabel']} zone transfer",
                    ]);
                    $manager->updateBankSnapshot($result['snapshot']);
                    $manager->setActiveBankTransfer((int) ($result['transfer']['id'] ?? 0));
                } catch (BankBridgeException $exception) {
                    if ($exception->unauthorized) {
                        $manager->clearBankConnection();
                    }

                    return back()->with('error', $exception->getMessage());
                }
            }
        }

        return redirect()->route('app.authorization');
    }

    public function cancelSession(Request $request, BankSonicBridge $bridge): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        if ($state['bank_linked'] && $state['bank_token'] !== null && $state['bank_transfer_id'] !== null) {
            try {
                $result = $bridge->cancelTransfer($state['bank_token'], $state['bank_transfer_id']);
                $manager->updateBankSnapshot($result['snapshot']);
            } catch (BankBridgeException $exception) {
                if ($exception->unauthorized) {
                    $manager->clearBankConnection();
                }
            }
        }

        $manager->resetSession();

        return redirect()->route('app.ready');
    }

    public function authorization(Request $request, BankSonicBridge $bridge): View
    {
        $manager = new SonicZkState($request->session());
        $state = $this->syncLiveSnapshot($manager, $bridge);

        $pendingTransfers = $state['bank_snapshot']['pending_transfers'] ?? [];
        $activeBankTransfer = null;
        if (is_array($pendingTransfers) && count($pendingTransfers) > 0) {
            foreach ($pendingTransfers as $candidate) {
                if ($state['bank_transfer_id'] !== null && (int) ($candidate['id'] ?? 0) === $state['bank_transfer_id']) {
                    $activeBankTransfer = $candidate;
                    break;
                }
            }
            $activeBankTransfer ??= $pendingTransfers[0];
        }

        return view('mobile.authorization', [
            'state' => $state,
            'activeBankTransfer' => $activeBankTransfer,
        ]);
    }

    public function verifyAuthorization(Request $request, BankSonicBridge $bridge): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $state = $manager->all();

        $pendingTransfers = $state['bank_snapshot']['pending_transfers'] ?? [];
        $targetTransferId = $state['bank_transfer_id']
            ?? (is_array($pendingTransfers) && isset($pendingTransfers[0]['id']) ? (int) $pendingTransfers[0]['id'] : null);

        if ($state['bank_linked'] && $state['bank_token'] !== null && $targetTransferId !== null) {
            $validated = $request->validate([
                'pin' => ['required', 'digits:6'],
            ]);

            try {
                $result = $bridge->authorizeTransfer($state['bank_token'], $targetTransferId, (string) $validated['pin']);
                $manager->updateBankSnapshot($result['snapshot']);
                $manager->setActiveBankTransfer(null, $result['transfer']);

                return redirect()->route('app.receipt');
            } catch (BankBridgeException $exception) {
                if ($exception->unauthorized) {
                    $manager->clearBankConnection();
                }

                return back()->withErrors(['pin' => $exception->getMessage()])->with('error', $exception->getMessage());
            }
        }

        $manager->completeAuthorization();

        return redirect()->route('app.receipt');
    }

    public function receipt(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('mobile.receipt', [
            'state' => $state,
            'bankReceipt' => $state['last_bank_receipt'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function syncLiveSnapshot(SonicZkState $manager, BankSonicBridge $bridge): array
    {
        $state = $manager->all();

        if (! $state['bank_linked'] || $state['bank_token'] === null) {
            return $state;
        }

        try {
            $snapshot = $bridge->snapshot($state['bank_token']);
            $manager->updateBankSnapshot($snapshot);

            return $manager->all();
        } catch (BankBridgeException $exception) {
            if ($exception->unauthorized) {
                $manager->clearBankConnection();
            }

            return $manager->all();
        }
    }
}
