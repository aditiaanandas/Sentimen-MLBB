<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\RatingController as AdminRatingController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $latestPredictions = \App\Models\Prediksi::with('algoritma')->latest()->take(10)->get();
    $dbAlgorithms = \App\Models\Algoritma::all();
    return view('dashboard', compact('latestPredictions', 'dbAlgorithms'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // User History Route
    Route::get('/history', [PrediksiController::class, 'riwayat'])->name('history.index');

    // Dashboard Analyze API Route
    Route::post('/api/analyze', [PrediksiController::class, 'analyzeApi'])->name('prediksi.analyze');

    // User Rating Routes
    Route::get('/rating', [RatingController::class, 'index'])->name('rating.index');
    Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');

    // User Feedback Route (from dashboard popup)
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});

// Admin Route Group
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::delete('/history/{id}', [HistoryController::class, 'destroy'])->name('history.destroy');

    // Admin Rating Routes
    Route::get('/rating', [AdminRatingController::class, 'index'])->name('rating.index');

    // Admin Feedback Routes
    Route::get('/feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');
    Route::delete('/rating/{id}', [AdminRatingController::class, 'destroy'])->name('rating.destroy');
});

require __DIR__.'/auth.php';
