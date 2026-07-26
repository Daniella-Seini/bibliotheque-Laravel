<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LivreController;
use App\Http\Controllers\LivreController as PublicLivreController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\Admin\HoraireController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\EmpruntController;


Route::get('/', [AccueilController::class, 'index']);

Route::get('/livres', [PublicLivreController::class, 'index']);

Route::get('/carte', function () {
    return view ('carte ');
});

Route::get('/contact', function () {
    return view ('contact ');
});
Route::get('/planning', [PlanningController::class, 'index']);

Route::get('/propos', function () {
    return view ('propos ');
});

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('livres', LivreController::class);
    Route::resource('horaires', HoraireController::class)->only(['index','update']);

});

Route::get('/livres/{livre}', [PublicLivreController::class, 'show'])->name('livres.show');

Route::get('/admin/login', [AuthController::class, 'login'])->name('login');

Route::post('/admin/login', [AuthController::class, 'authenticate']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')
    ->middleware('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('livres', LivreController::class);

        Route::resource('horaires', HoraireController::class)->only(['index', 'update']);

        Route::get('/emprunts', [EmpruntController::class, 'index'])->name('emprunts.index');
        Route::post('/emprunts', [EmpruntController::class, 'store'])->name('emprunts.store');
        Route::post('/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');
        

        Route::get('livres-disponibles', [DashboardController::class, 'livresDisponibles'])
            ->name('livres.disponibles');

        Route::get('livres-indisponibles', [DashboardController::class, 'livresIndisponibles'])
            ->name('livres.indisponibles');
    });