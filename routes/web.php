<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternetController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtablissementController;
use App\Http\Controllers\UsersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
            //Login-pages
Route::get('/', function () {
    return view('auth.login');
})->middleware(['guest']);


Route::middleware(['auth'])->group(function () {
            // dashboard-page
        Route::get('/home',[DashboardController::class,'index'])->name('dashboard');

            //Etablissement-pages
        Route::resource('/etablissement',EtablissementController::class)->except('update','destroy');
        Route::get('export-etablissements', [EtablissementController::class, 'export'])->name('etablissement-export');

        Route::middleware(['is_admin'])->group(function () {
            Route::put('/etablissement',[EtablissementController::class,'update'])->name('etablissement.update');
            Route::delete('/etablissement',[EtablissementController::class,'destroy'])->name('etablissement.destroy');
            Route::post('/import-etablissements', [EtablissementController::class, 'import'])->name('import.etablissements');
        });

            //Materiel-pages
        Route::resource('/materiel',MaterielController::class)->except('update','destroy');
        Route::get('export-materiel', [MaterielController::class, 'export'])->name('export.materiel');

        Route::middleware(['is_admin'])->group(function () {
            Route::put('/materiel',[MaterielController::class,'update'])->name('materiel.update');
            Route::delete('/materiel',[MaterielController::class,'destroy'])->name('materiel.destroy');
            Route::post('/import-materiel', [MaterielController::class, 'import'])->name('import.materiel');
        });

            //Internet-pages
        Route::resource('/internet',InternetController::class)->except('update','destroy');
        Route::get('export-internet', [InternetController::class, 'export'])->name('export.internet');

        Route::middleware(['is_admin'])->group(function () {
            Route::put('/internet',[InternetController::class,'update'])->name('internet.update');
            Route::delete('/internet',[InternetController::class,'destroy'])->name('internet.destroy');
            Route::post('/import-internet', [InternetController::class, 'import'])->name('import.internet');
        });
        
            //Users-pages
        Route::middleware(['is_admin'])->group(function () {
            Route::resource('/users',UsersController::class)->except('update','destroy');
            Route::put('/users',[UsersController::class,'update'])->name('users.update');
            Route::delete('/users',[UsersController::class,'destroy'])->name('users.destroy');
        });
});
Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
