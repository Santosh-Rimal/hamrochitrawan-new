<?php



use App\Http\Controllers\Frontend\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/about-us', [FrontendController::class, 'about'])->name('aboutus');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/achievements', [FrontendController::class, 'achievements'])->name('achievements');
Route::get('/news', [FrontendController::class, 'news'])->name('news');
Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
Route::get('/download', [FrontendController::class, 'download'])->name('downloads');
Route::get('/reports', [FrontendController::class, 'report'])->name('reports');
Route::get('/contacts', [FrontendController::class, 'contact'])->name('contacts');
Route::post('/contact', [FrontendController::class, 'contactSubmit'])->name('contact.submit');
