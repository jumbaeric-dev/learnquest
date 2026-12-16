<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Child\HomeController;
use App\Http\Controllers\Api\V1\Child\LearningController;
use App\Http\Controllers\Api\V1\Child\NovaController;
use App\Http\Controllers\Api\V1\Child\ProfileController;
use App\Http\Controllers\Api\V1\Parent\ChildrenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| Mobile API v1
|--------------------------------------------------------------------------
|
| Bearer-token (Sanctum) JSON API for the Android and iOS apps.
| Child tokens carry the "child" ability, parent tokens "parent".
| A parent token acts on a child only through the X-Child-Id header, in
| preview mode: nothing is saved to the child's progress.
|
*/
Route::prefix('v1')->name('api.v1.')->middleware('api.locale')->group(function () {
    Route::post('/auth/child/login', [AuthController::class, 'childLogin'])
        ->middleware('throttle:20,1')
        ->name('auth.child.login');

    Route::post('/auth/parent/login', [AuthController::class, 'parentLogin'])
        ->middleware('throttle:20,1')
        ->name('auth.parent.login');
    Route::post('/auth/parent/register', [AuthController::class, 'registerParent'])
        ->middleware('throttle:6,1')
        ->name('auth.parent.register');

    Route::middleware(['auth:sanctum', 'throttle:120,1'])->group(function () {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        Route::prefix('parent')
            ->name('parent.')
            ->middleware(['api.parent', 'ability:parent'])
            ->group(function () {
                Route::get('/children', [ChildrenController::class, 'index'])->name('children.index');
                Route::post('/children', [ChildrenController::class, 'store'])->name('children.store');
                Route::patch('/children/{child}', [ChildrenController::class, 'update'])
                    ->whereNumber('child')->name('children.update');
                Route::patch('/children/{child}/status', [ChildrenController::class, 'setActive'])
                    ->whereNumber('child')->name('children.status');
                Route::post('/children/{child}/pin', [ChildrenController::class, 'resetPin'])
                    ->whereNumber('child')->name('children.pin');
                Route::delete('/children/{child}', [ChildrenController::class, 'destroy'])
                    ->whereNumber('child')->name('children.destroy');
            });

        Route::prefix('child')
            ->name('child.')
            ->middleware(['ability:child,parent', 'api.child'])
            ->group(function () {
                Route::get('/home', [HomeController::class, 'dashboard'])->name('home');
                Route::get('/journey', [HomeController::class, 'journey'])->name('journey');
                Route::get('/worlds', [HomeController::class, 'worlds'])->name('worlds');
                Route::get('/worlds/{subject:slug}', [HomeController::class, 'world'])->name('world');
                Route::get('/courses', [HomeController::class, 'courses'])->name('courses');

                Route::get('/daily-challenges', [HomeController::class, 'dailyChallenges'])
                    ->name('challenges');
                Route::post('/daily-challenges/{key}/claim', [HomeController::class, 'claimDailyChallenge'])
                    ->name('challenges.claim');

                Route::get('/courses/{course}', [LearningController::class, 'course'])
                    ->whereNumber('course')->name('course');
                Route::get('/lessons/{lesson}', [LearningController::class, 'lesson'])
                    ->whereNumber('lesson')->name('lesson');
                Route::get('/activities/{activity}', [LearningController::class, 'activity'])
                    ->whereNumber('activity')->name('activity');
                Route::post('/activities/{activity}/submit', [LearningController::class, 'submit'])
                    ->whereNumber('activity')->middleware('throttle:60,1')->name('activity.submit');
                Route::post('/activities/{activity}/complete', [LearningController::class, 'complete'])
                    ->whereNumber('activity')->middleware('throttle:60,1')->name('activity.complete');
                    
                Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

                Route::get('/nova/messages', [NovaController::class, 'messages'])->name('nova.messages');
                Route::post('/nova/messages', [NovaController::class, 'send'])
                    ->middleware('throttle:20,1')->name('nova.send');
            });
    });
});

// IntaSend server-to-server webhook. Authentication uses the configured challenge plus API status verification.
Route::post('/webhooks/intasend', \App\Http\Controllers\Webhooks\IntaSendWebhookController::class)
    ->middleware('throttle:60,1')
    ->name('webhooks.intasend');

// Paystack signed server-to-server webhook. Settlement is confirmed via transaction verification.
Route::post('/webhooks/paystack', \App\Http\Controllers\Webhooks\PaystackWebhookController::class)
    ->middleware('throttle:60,1')
    ->name('webhooks.paystack');

// PayPal signed server-to-server webhook. The controller verifies the transmission and reconciles via Orders v2.
Route::post('/webhooks/paypal', \App\Http\Controllers\Webhooks\PayPalWebhookController::class)
    ->middleware('throttle:60,1')
    ->name('webhooks.paypal');