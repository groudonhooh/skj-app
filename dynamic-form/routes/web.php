<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FormController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', [FormController::class, 'dashboard'])->name('dashboard');
Route::resource('forms', FormController::class);
Route::get('forms/{form}/entries', [FormController::class, 'entries'])->name('forms.entries');
Route::get('forms/{form}/export', [FormController::class, 'export'])->name('forms.export');
Route::post('forms/{form}/responses', [FormController::class, 'submitResponse'])->name('forms.responses.store');
