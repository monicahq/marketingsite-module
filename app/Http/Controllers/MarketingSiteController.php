<?php

namespace Modules\MarketingSite\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\MarketingSite\Http\Helper;
use Illuminate\Support\Str;

class MarketingSiteController extends Controller
{
    public function index()
    {
        $policyFile = Helper::localizedMarkdownPath('home.md');

        return view('marketingsite::index')
            ->with('markdown', Str::markdown(file_get_contents($policyFile)));
    }
}
