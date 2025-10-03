<?php

use App\Http\Controllers\API\FeedController;
use App\Http\Controllers\API\MailerController;
use App\Http\Controllers\API\MatcherController;
use App\Http\Controllers\API\UserController;
use App\Http\Middleware\VerifySignature;
use Illuminate\Support\Facades\Route;

Route::middleware([VerifySignature::class])->prefix('v1')->group(function () {
    Route::name('auth.')->prefix('auth')->group(function () {
        Route::post('/', [UserController::class, 'init'])->name('init');
        Route::get('/profile/{guest}', [UserController::class, 'profile'])->name('profile');
        Route::put('/update-location/{guest}', [UserController::class, 'updateLocation'])->name('update-location');
    });

    Route::name('feed.')->prefix('feed')->group(function () {
        Route::get('/', [FeedController::class, 'index'])->name('index');
    });

    Route::name('matcher.')->prefix('matcher')->group(function () {
        Route::post('/like', [MatcherController::class, 'like'])->name('like');
        Route::post('/pass', [MatcherController::class, 'pass'])->name('pass');
        Route::get('/liked', [MatcherController::class, 'likedUsers'])->name('liked');
    });
});

Route::get('/admin/notify-high-likes', [MailerController::class, 'notifyHighLikes']);
