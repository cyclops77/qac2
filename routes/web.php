<?php

use App\Http\Controllers\DocController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FeatureActionController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\ModuleController;
use Illuminate\Support\Facades\Route;

Route::get('/module', [ModuleController::class, 'index'])->name('module.index');
Route::get('/module/create', [ModuleController::class, 'create'])->name('module.create');
Route::post('/module/create', [ModuleController::class, 'store'])->name('module.create');

Route::get('/feature', [FeatureController::class, 'index'])->name('feature.index');
Route::get('/feature/create', [FeatureController::class, 'create'])->name('feature.create');
Route::post('/feature/create', [FeatureController::class, 'store'])->name('feature.create');

Route::get('/featureaction', [FeatureActionController::class, 'index'])->name('featureaction.index');
Route::get('/featureaction/create', [FeatureActionController::class, 'create'])->name('featureaction.create');
Route::post('/featureaction/create', [FeatureActionController::class, 'store'])->name('featureaction.create');

Route::get('/exports', [ExportController::class, 'index']);
Route::get('/doc/', [DocController::class, 'index'])->name('doc.index');
Route::get('/doc/create/{featureActionID}', [DocController::class, 'create'])->name('doc.create');
Route::get('/doc/edit/{id}', [DocController::class, 'edit'])->name('doc.edit');
Route::put('/doc/edit/{id}', [DocController::class, 'update'])->name('doc.update');
Route::post('/doc/create', [DocController::class, 'store'])->name('doc.store');