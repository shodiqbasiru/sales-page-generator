<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesPageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/generate', [SalesPageController::class, 'create'])->name('sales.create');
    Route::post('/generate', [SalesPageController::class, 'store'])->name('sales.store');
    Route::get('/history', [SalesPageController::class, 'index'])->name('sales.index');
    Route::get('/preview/{salesPage}', [SalesPageController::class, 'show'])->name('sales.show');
    Route::delete('/sales/{salesPage}', [SalesPageController::class, 'destroy'])->name('sales.destroy');
    Route::get('/sales/{salesPage}/edit', [SalesPageController::class, 'edit'])->name('sales.edit');
    Route::put('/sales/{salesPage}/regenerate', [SalesPageController::class, 'regenerate'])->name('sales.regenerate');
    Route::get('/export/{salesPage}', [SalesPageController::class, 'export'])->name('sales.export');
});

require __DIR__ . '/auth.php';
