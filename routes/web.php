<?php

use App\Http\Controllers\DeviceHandoverController;
use App\Http\Controllers\DeviceController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IssueReportController;
use App\Http\Controllers\KbArticleController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('handovers', [DeviceHandoverController::class, 'index'])->name('handovers.index');
    Route::get('handovers/{handover}', [DeviceHandoverController::class, 'show'])->name('handovers.show')->whereNumber('handover');
    Route::get('handovers/{handover}/pdf', [DeviceHandoverController::class, 'pdf'])->name('handovers.pdf')->whereNumber('handover');
    Route::post('handovers/{handover}/acknowledge', [DeviceHandoverController::class, 'acknowledge'])->name('handovers.acknowledge')->whereNumber('handover');
    Route::resource('issues', IssueReportController::class)->parameters(['issues' => 'issue']);
    Route::get('kb', [KbArticleController::class, 'index'])->name('kb.index');
    Route::get('kb/{article}', [KbArticleController::class, 'show'])->name('kb.show')->whereNumber('article');
    Route::view('support', 'support')->name('support');
});

Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::resource('devices', DeviceController::class);
    Route::resource('handovers', DeviceHandoverController::class)->except(['index', 'show']);
    Route::resource('kb', KbArticleController::class)->parameters(['kb' => 'article'])->except(['index', 'show']);
});

require __DIR__.'/auth.php';
