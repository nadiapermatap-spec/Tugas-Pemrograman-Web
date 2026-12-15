<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;

Route::get('/', fn () => view('home'));
Route::resource('patients', PatientController::class)
    ->except(['show','create']);
