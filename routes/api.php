<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SubscriberController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\AlertRuleController;
use App\Http\Controllers\Api\WebhookSourceController;
use App\Http\Controllers\Api\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public Webhook Endpoint
Route::post(
    'webhooks/{project_uuid}/{source_key}',
    [WebhookController::class, 'handle']
);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('tenant')->group(function () {

    Route::apiResource('projects', ProjectController::class)
        ->except(['destroy']);

    Route::get(
        'projects/{project}/subscribers',
        [SubscriberController::class, 'index']
    );

    Route::post(
        'projects/{project}/subscribers',
        [SubscriberController::class, 'store']
    );

    Route::get(
        'projects/{project}/notifications',
        [NotificationController::class, 'index']
    );

    Route::get(
        'projects/{project}/alert-rules',
        [AlertRuleController::class, 'index']
    );

    Route::post(
        'projects/{project}/alert-rules',
        [AlertRuleController::class, 'store']
    );

    Route::post(
        'projects/{project}/webhook-sources',
        [WebhookSourceController::class, 'store']
    );
});