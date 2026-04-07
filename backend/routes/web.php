<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WebAdmin\DashboardController;
use App\Http\Controllers\WebAdmin\VendorController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Alias for Breeze default redirects
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors');
    Route::post('/vendors/{id}/verify', [VendorController::class, 'verify'])->name('vendors.verify');
    Route::get('/tenders', [\App\Http\Controllers\WebAdmin\TenderController::class, 'index'])->name('tenders');
    Route::get('/tenders/create', [\App\Http\Controllers\WebAdmin\TenderController::class, 'create'])->name('tenders.create');
    Route::post('/tenders', [\App\Http\Controllers\WebAdmin\TenderController::class, 'store'])->name('tenders.store');
    Route::patch('/tenders/{id}/status', [\App\Http\Controllers\WebAdmin\TenderController::class, 'updateStatus'])->name('tenders.status');
    Route::get('/tenders/{id}', [\App\Http\Controllers\WebAdmin\TenderController::class, 'show'])->name('tenders.show');
    Route::get('/tenders/{id}/edit', [\App\Http\Controllers\WebAdmin\TenderController::class, 'edit'])->name('tenders.edit');
    Route::put('/tenders/{id}', [\App\Http\Controllers\WebAdmin\TenderController::class, 'update'])->name('tenders.update');
    Route::post('/tenders/{id}/winner', [\App\Http\Controllers\WebAdmin\TenderController::class, 'selectWinner'])->name('tenders.winner');
    Route::post('/tenders/{id}/rate', [\App\Http\Controllers\WebAdmin\TenderController::class, 'rateWinner'])->name('tenders.rate');
    Route::post('/tenders/{id}/aanwijzing', [\App\Http\Controllers\WebAdmin\TenderController::class, 'storeAanwijzing'])->name('tenders.aanwijzing');
    Route::get('/tenders/{id}/po', [\App\Http\Controllers\WebAdmin\TenderController::class, 'printPo'])->name('tenders.po');

    // Secure Download
    Route::get('/secure-download', [\App\Http\Controllers\WebAdmin\SecureDownloadController::class, 'download'])->name('secure.download');

    Route::get('/bidding-monitor', [\App\Http\Controllers\WebAdmin\BiddingMonitorController::class, 'index'])->name('bidding.monitor');
});

// Signed route for Vendor to securely print their PO
Route::get('/vendor-po/{tender}', [\App\Http\Controllers\WebAdmin\TenderController::class, 'vendorPublicPo'])->name('vendor.po.public')->middleware('signed');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
