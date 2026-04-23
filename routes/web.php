<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| PUBLIC PROJECT ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('projects.public.index');
});

Route::get('/projects-public',
    [ProjectController::class, 'publicIndex']
)->name('projects.public.index');

Route::get('/projects-public/{pid}',
    [ProjectController::class, 'publicShow']
)->name('projects.public.show');

Route::get('/projects-public/{pid}/contact',
    [ProjectController::class, 'publicContactForm']
)->name('projects.public.contact');

Route::post('/projects-public/{pid}/contact',
    [ProjectController::class, 'publicContactSend']
)->name('projects.public.contact.send');


/*
|--------------------------------------------------------------------------
| FIX FOR MISSING DASHBOARD ROUTE
|--------------------------------------------------------------------------
|
| Breeze/Fortify still reference "dashboard" internally.
| This prevents RouteNotFoundException errors.
|
*/

Route::get('/dashboard', function () {
    return redirect('/projects');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| PRIVATE (AUTHENTICATED) PROJECT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/projects',
        [ProjectController::class, 'index']
    )->name('projects.index');

    Route::get('/projects/create',
        [ProjectController::class, 'create']
    )->name('projects.create');

    Route::post('/projects',
        [ProjectController::class, 'store']
    )->name('projects.store');

    Route::get('/projects/{pid}',
        [ProjectController::class, 'show']
    )->name('projects.show');

    Route::get('/projects/{pid}/edit',
        [ProjectController::class, 'edit']
    )->name('projects.edit');

    Route::put('/projects/{pid}',
        [ProjectController::class, 'update']
    )->name('projects.update');

    Route::delete('/projects/{pid}',
        [ProjectController::class, 'destroy']
    )->name('projects.destroy');
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Laravel Breeze / UI / Fortify)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
