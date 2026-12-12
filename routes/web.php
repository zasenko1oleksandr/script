<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StatsController;
use App\Http\Middleware\TrackVisit;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CabinetController;

Route::middleware(TrackVisit::class)->group(function () {

    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    Route::resource('books', BookController::class);
    Route::resource('country', CountryController::class);

    Route::get(
        '/say/{message?}',
        [SiteController::class, 'say']
    )->name('site.say');

    Route::get(
        '/entry',
        [SiteController::class, 'entry']
    )->name('entry.form');

    Route::post(
        '/entry',
        [SiteController::class, 'entryStore']
    )->name('entry.store');

    Route::view(
        '/about',
        'site.about'
    )->name('site.about');

    Route::view(
        '/contact',
        'site.contact'
    )->name('site.contact');

    Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
    Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
    Route::get('/stats/routes', [StatsController::class, 'routeStats'])->name('stats.routes');

    Route::get(
        '/blog/admin',
        [BlogController::class, 'admin']
    )->name('blog.admin');

    Route::get(
        '/blog/{blog}/tags',
        [BlogController::class, 'tags']
    )->name('blog.tags');

    Route::post(
        '/blog/{blog}/tags',
        [BlogController::class, 'tagsStore']
    )->name('blog.tags.store');

    Route::middleware('auth')->group(function () {
        Route::get('/blog/admin', [
            BlogController::class, 'admin'
        ])->name('blog.admin');
        Route::get('/blog/{blog}/tags', [
            BlogController::class, 'tags'
        ])->name('blog.tags');
        Route::post('/blog/{blog}/tags', [
            BlogController::class, 'tagsStore'
        ])->name('blog.tags.store');
        Route::resource('blog', BlogController::class)->except(['index', 'show']);
        Route::resource('filters', FilterController::class)->except(['show']);
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/users', [
            UserController::class, 'index'
        ])->name('users.index');
        Route::get('/users/{user}/edit', [
            UserController::class, 'edit'
        ])->name('users.edit');
        Route::put('/users/{user}', [
            UserController::class, 'update'
        ])->name('users.update');
        Route::delete('/users/{user}', [
            UserController::class, 'destroy'
        ])->name('users.destroy');
    });

    Route::get(
        '/cabinet',
        [CabinetController::class, 'index']
    )->middleware('auth')->name('cabinet');

    Route::resource('blog', BlogController::class);
    Route::resource('filters', FilterController::class)->except(['show']);
    Route::get('/blog/admin', [BlogController::class, 'admin'])->name('blog.admin');
    Route::resource('blog', BlogController::class);
    require __DIR__ . '/auth.php';
    Route::get('/blog', [
        BlogController::class, 'index'
    ])->name('blog.index');
    Route::get('/blog/{blog}', [
        BlogController::class, 'show'
    ])->name('blog.show');
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

    Route::middleware('auth')->group(function () {
        Route::resource('books', BookController::class)->except(['index', 'show']);
    });

    require __DIR__ . '/auth.php';
});
