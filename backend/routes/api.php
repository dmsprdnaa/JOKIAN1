<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\TenderController;
use App\Http\Controllers\Api\BiddingController;
use App\Http\Controllers\Api\WinnerController;
use App\Http\Controllers\Api\DashboardController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']); // Direct Reset

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/user/update-password', [AuthController::class, 'updatePassword']);

    Route::post('/vendor/documents', [VendorController::class, 'uploadDocument']);
    Route::get('/vendor/documents', [VendorController::class, 'myDocuments']);
    
    // Notifications API
    Route::get('/notifications', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
    Route::post('/notifications/token', [\App\Http\Controllers\Api\NotificationController::class, 'updateToken']);
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);

    Route::get('/admin/vendors', [VendorController::class, 'index']);
    Route::post('/admin/vendors/{id}/verify', [VendorController::class, 'verifyVendor']);

    Route::get('/tenders', [TenderController::class, 'index']);
    Route::get('/tenders/{id}', [TenderController::class, 'show']);
    Route::post('/tenders/{id}/join', [TenderController::class, 'joinTender']);
    
    Route::get('/tenders/{id}/aanwijzing', [TenderController::class, 'getAanwijzings']);

    Route::post('/admin/tenders', [TenderController::class, 'store']);
    Route::patch('/admin/tenders/{id}/status', [TenderController::class, 'updateStatus']);
    Route::post('/admin/tenders/{id}/aanwijzing', [TenderController::class, 'storeAanwijzing']);

    Route::post('/tenders/{id}/bids', [BiddingController::class, 'submitBid']);
    Route::get('/admin/tenders/{id}/bids', [BiddingController::class, 'getBids']);

    Route::post('/admin/tenders/{id}/winner', [WinnerController::class, 'selectWinner']);
    Route::get('/tenders/{id}/result', [WinnerController::class, 'getResult']);
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);
});
