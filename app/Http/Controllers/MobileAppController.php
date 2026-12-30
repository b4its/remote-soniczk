<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SelectZoneRequest;
use App\Http\Requests\UpdatePreferencesRequest;
use App\Support\SonicZkState;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handles the five SONIC-ZK mobile companion application screens and session transitions.
 */
final class MobileAppController extends Controller
{
    public function ready(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('mobile.ready', ['state' => $state]);
    }

    public function preferences(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('mobile.preferences', ['state' => $state]);
    }

    public function updatePreferences(UpdatePreferencesRequest $request): RedirectResponse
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

        return redirect()
            ->route('app.preferences')
            ->with('status', 'Preferences saved.');
    }

    public function session(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('mobile.session', ['state' => $state]);
    }

    public function selectZone(SelectZoneRequest $request): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $manager->selectZone((string) $request->validated()['zone']);

        return redirect()->route('app.authorization');
    }

    public function cancelSession(Request $request): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $manager->resetSession();

        return redirect()->route('app.ready');
    }

    public function authorization(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('mobile.authorization', ['state' => $state]);
    }

    public function verifyAuthorization(Request $request): RedirectResponse
    {
        $manager = new SonicZkState($request->session());
        $manager->completeAuthorization();

        return redirect()->route('app.receipt');
    }

    public function receipt(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('mobile.receipt', ['state' => $state]);
    }
}
