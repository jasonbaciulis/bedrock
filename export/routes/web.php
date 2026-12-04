<?php

declare(strict_types=1);

use App\Http\Controllers\SubscribeNewsletterController;
use Illuminate\Support\Facades\Route;

Route::post('newsletter', SubscribeNewsletterController::class)
    ->middleware('throttle:10,1')
    ->name('newsletter');
