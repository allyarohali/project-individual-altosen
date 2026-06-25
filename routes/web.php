<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;

/*
|--------------------------------------------------------------------------
| FRONTEND WEBSITE
|--------------------------------------------------------------------------
*/

/* HOME */
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/* ABOUT */
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

/* CONTACT */
Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

/* ARTIKEL */
Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles');

Route::get('/articles/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {

    /* Dashboard */
    Route::get(
        '/admin/dashboard',
        [DashboardController::class, 'index']
    )->name('admin.dashboard');

    /* Export PDF */
    Route::get(
        '/admin/articles/pdf',
        [AdminArticleController::class, 'exportPdf']
    )->name('articles.pdf');

    /* CRUD Artikel */
    Route::resource(
        '/admin/articles',
        AdminArticleController::class
    );

});
