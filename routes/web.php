<?php

use App\Livewire\Inventory\Manager;
use App\Livewire\Reports\DailyClosing;
use App\Livewire\Sales\History;
use App\Livewire\Pos\Terminal;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('pos', Terminal::class)->name('pos.terminal');
    Route::get('inventory', Manager::class)->name('inventory.manager');
    Route::get('sales/history', History::class)->name('sales.history');
    Route::get('reports/daily-closing', DailyClosing::class)->name('reports.daily-closing');
});

require __DIR__ . '/settings.php';
