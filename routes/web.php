<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DemandesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StagiairesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/stage/create', function () {
    return view('demande');
});

Route::get('/admin/login', function () {
    return view('login');
});


Route::post('/submit-student', [StudentController::class, 'store']);



Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');

Route::post('/login-admin', [AdminAuthController::class, 'login']);

Route::get('/dashboard', function () {
    return view('home');
})->middleware('auth');
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');


Route::get('/home', [HomeController::class, 'index']);
Route::get('/demandes', [DemandesController::class, 'index']);
Route::get('/stagiaires', [StagiairesController::class, 'index']);
Route::get('/services',[ServicesController::class,'index']);
Route::get('/settings', [SettingsController::class, 'index']);


Route::post('/demandes/{id}/accepter', [DemandesController::class, 'accepter']);
Route::post('/demandes/{id}/refuser', [DemandesController::class, 'refuser']);





use Illuminate\Support\Facades\Storage;

Route::get('/view-cv/{filename}', function ($filename) {
    $path = storage_path('app/public/cvs/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $filename . '"'
    ]);
})->name('cv.view');


Route::post('/demandes/{id}/modifier', [DemandesController::class, 'modifier']);



Route::patch('/stagiaires/{id}/hide', [StagiairesController::class, 'hide'])->name('stagiaires.hide');
Route::patch('/stagiaires/{id}/restore', [StagiairesController::class, 'restore'])->name('stagiaires.restore');
Route::get('/stagiaires', [StagiairesController::class, 'index'])->name('stagiaires.index');

Route::patch('/demandes/{id}/hide', [DemandesController::class, 'hide'])->name('demandes.hide');
Route::patch('/demandes/{id}/restore', [DemandesController::class, 'restore'])->name('demandes.restore');


Route::get('/demandes', [DemandesController::class, 'index'])->name('demandes.index');


Route::put('/stagiaires/{id}/update-data', [StagiairesController::class, 'updateData'])->name('stagiaires.updateData');

Route::get('/stagiaires/{id}/print-demande', [StagiairesController::class, 'printDemande'])->name('stagiaires.printDemande');




Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
Route::get('/services/create', [ServicesController::class, 'create'])->name('services.create');
Route::get('/services/{id}/edit', [ServicesController::class, 'edit'])->name('services.edit');
Route::get('/services/{id}', [ServicesController::class, 'show'])->name('services.show');
Route::post('/services', [ServicesController::class, 'store'])->name('services.store');
Route::put('/services/{id}', [ServicesController::class, 'update'])->name('services.update');
Route::delete('/services/{id}', [ServicesController::class, 'destroy'])->name('services.destroy');



Route::middleware(['auth'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/name', [SettingsController::class, 'updateName'])->name('settings.updateName');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

});
