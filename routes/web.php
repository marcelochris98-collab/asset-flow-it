<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\EtagereController;
use App\Http\Controllers\ComposantController;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\GreffeController;
use App\Http\Controllers\MarqueController;
use App\Http\Controllers\ModeleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/api/etageres', function(\Illuminate\Http\Request $request) {
    return \App\Models\Etagere::where('zone_id', $request->zone_id)->get(['id','libelle']);
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:Responsable IT,Technicien'])->group(function () {
        Route::resource('equipements', EquipementController::class);
        Route::resource('zones', ZoneController::class);
        Route::resource('etageres', EtagereController::class);
        Route::resource('composants', ComposantController::class);
        Route::resource('diagnostics', DiagnosticController::class);
        Route::resource('greffes', GreffeController::class);
        Route::resource('marques', MarqueController::class);
        Route::resource('modeles', ModeleController::class);
    });

    Route::middleware(['role:Responsable IT'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::post('equipements/{equipement}/pilon', [EquipementController::class, 'pilon'])
             ->name('equipements.pilon');
    });
});

require __DIR__.'/auth.php';
