<?php

use App\Http\Controllers\Admin\HitungController;
use \App\Http\Controllers\Admin\KriteriaController;
use \App\Http\Controllers\Admin\AlternatifController;
use \App\Http\Controllers\Admin\MobilController;
use \App\Http\Controllers\Admin\TestSupabaseController;
use \App\Http\Controllers\HomeController;
use \App\Http\Controllers\Admin\DashboardController;
use \App\Http\Controllers\Admin\MessageController;
use \App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('homepage');
Route::get('detail/{mobil:slug}', [\App\Http\Controllers\HomeController::class, 'detail'])->name('detail');
Route::get('about', [\App\Http\Controllers\HomeController::class, 'about'])->name('about');
Route::get('contact', [\App\Http\Controllers\HomeController::class, 'contact'])->name('contact');
Route::post('contact', [\App\Http\Controllers\HomeController::class, 'contactStore'])->name('contact.store');
Route::get('spk', [\App\Http\Controllers\HomeController::class, 'spk'])->name('spk');

Route::get('admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard.index')
    ->middleware('is_admin');

Route::get('admin/messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])->name('admin.messages.index');

// Supabase Testing Route
Route::get('admin/test-supabase', [TestSupabaseController::class, 'index'])->name('admin.test-supabase.index');
Route::post('admin/test-supabase/upload', [TestSupabaseController::class, 'testUpload'])->name('admin.test-supabase.upload');
Route::get('admin/test-supabase/logs', [TestSupabaseController::class, 'logs'])->name('admin.test-supabase.logs');

Route::resource('admin/mobils', \App\Http\Controllers\Admin\MobilController::class);
Route::get('admin/mobils/check-slug', [\App\Http\Controllers\Admin\MobilController::class, 'checkSlug'])->name('admin.mobils.checkSlug');
Route::resource('admin/kriteria', KriteriaController::class);
Route::resource('admin/alternatif', AlternatifController::class);
Route::get('admin/hitung', [\App\Http\Controllers\Admin\HitungController::class, 'hitung'])->name('hitung');
Route::get('profile', [ProfileController::class, 'show'])->name('profile');
Route::post('profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
Route::post('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
