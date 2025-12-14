<?php

use App\Models\Category;
use App\Models\Participant;
use Illuminate\Http\Request;
use App\Livewire\BracketViewer;
use App\Livewire\DashboardSilat;
use App\Services\BracketService;
use App\Livewire\ParticipantManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// GROUP ROUTE KHUSUS ADMIN / PANITIA
Route::middleware(['auth', 'verified'])->group(function () {

    // Ganti route dashboard lama dengan Livewire DashboardSilat
    Route::get('/dashboard', DashboardSilat::class)->name('dashboard');

    // Route Navigasi Lainnya (Sudah dibuat sebelumnya)
    Route::get('/category/{categoryId}/participants', ParticipantManager::class)->name('category.participants');
    Route::get('/bracket/{categoryId}', BracketViewer::class)->name('bracket.view');
});

Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');

require __DIR__ . '/auth.php';
