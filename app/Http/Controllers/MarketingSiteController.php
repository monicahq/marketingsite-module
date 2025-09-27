<?php

namespace Modules\MarketingSite\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MarketingSiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('marketingsite::index');
    }
}
