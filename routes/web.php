<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\ApplicationController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');


/*
|--------------------------------------------------------------------------
| REDIRECT BY ROLE
|--------------------------------------------------------------------------
*/
Route::get('/redirect-by-role', function () {

    $user = auth()->user();

    if ($user->role === 'empresa') {

        return redirect()->route('dashboard.empresa');

    }

    return redirect()->route('dashboard.trabajador');

})->middleware('auth');


/*
|--------------------------------------------------------------------------
| AUTH ZONES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARDS
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard/trabajador', function () {

        return view('dashboards.trabajador');

    })->name('dashboard.trabajador');


    Route::get('/dashboard/empresa', function () {

        return view('dashboards.empresa');

    })->name('dashboard.empresa');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD DEFAULT
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $user = auth()->user();

        if ($user->role === 'empresa') {

            return redirect()->route('dashboard.empresa');

        }

        return redirect()->route('dashboard.trabajador');

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | JOB POSTS
    |--------------------------------------------------------------------------
    */

    Route::resource('job-posts', JobPostController::class);


    /*
    |--------------------------------------------------------------------------
    | APPLICATIONS
    |--------------------------------------------------------------------------
    */

    // trabajador postula
    Route::post('/apply/{job}', [ApplicationController::class, 'store'])
        ->name('applications.store');

    // empresa ve postulaciones
    Route::get('/job-posts/{job}/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');

});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';