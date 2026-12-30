<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\SonicZkState;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Handles the three public ATM / payment terminal screen views (Screen A, B, and C).
 */
final class TerminalController extends Controller
{
    public function idle(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('terminal.idle', ['state' => $state]);
    }

    public function privacy(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('terminal.privacy', ['state' => $state]);
    }

    public function dispense(Request $request): View
    {
        $state = (new SonicZkState($request->session()))->all();

        return view('terminal.dispense', ['state' => $state]);
    }
}
