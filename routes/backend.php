<?php

use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\AchievementController;
use App\Http\Controllers\Backend\BranchController;
use App\Http\Controllers\Backend\CommitteeController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\DownloadController;
use App\Http\Controllers\Backend\GalleryController;
use App\Http\Controllers\Backend\HistoryController;
use App\Http\Controllers\Backend\LoanController;
use App\Http\Controllers\Backend\MemberController;
use App\Http\Controllers\Backend\MissionController;
use App\Http\Controllers\Backend\NoticeController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\SavingController;
use App\Http\Controllers\Backend\ServiceCategoryController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\VisionController;
use Illuminate\Support\Facades\Route;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('notices', NoticeController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('sliders',SliderController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('members',MemberController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('savings',SavingController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('loans',LoanController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('reports', ReportController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('abouts',AboutController::class)->only('index','update','edit');
});


Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('visions',VisionController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('missions',MissionController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('histories',HistoryController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('committies',CommitteeController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('branches',BranchController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('servicescategories',ServiceCategoryController::class);;
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('services',ServiceController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('achivements',AchievementController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('galleries',GalleryController::class);
});


Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('downloads',DownloadController::class);
});

Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('contacts',ContactController::class);
    });
    Route::get('contacts',[ContactController::class,'markRead'])->name('contacts.markRead');