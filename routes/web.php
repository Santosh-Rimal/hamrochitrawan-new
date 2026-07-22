<?php

use App\Http\Controllers\Backend\MemberController;
use App\Http\Controllers\Backend\NoticeController;
use App\Http\Controllers\Backend\SliderController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});


Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Route::get('news', IndexNews::class)->name('backend.news.index');
    // Route::get('news/create', CreateNews::class)->name('backend.news.create');
    // Route::get('news/{id}/edit', EditNews::class)->name('backend.news.edit');
    // Route::get('news/{id}/show', ShowNews::class)->name('backend.news.show');
    Route::resource('notices', NoticeController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('members',MemberController::class);
});

require __DIR__.'/settings.php';
// require __DIR__.'/backend.php';
// require __DIR__.'/frontend.php';
