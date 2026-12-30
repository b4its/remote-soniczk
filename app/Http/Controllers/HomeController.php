<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\SonicZkEssayData;
use Illuminate\Contracts\View\View;

/**
 * Renders the SONIC-ZK landing page with structured essay data.
 */
final class HomeController extends Controller
{
    public function __invoke(SonicZkEssayData $essayData): View
    {
        return view('home', $essayData->payload());
    }
}
