<?php

use Illuminate\Support\Facades\Route;
use Modules\MarketingSite\Http\Controllers\MarketingSiteController;

Route::resource('home', MarketingSiteController::class)->names('marketingsite');
