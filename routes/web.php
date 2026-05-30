<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\AuthController;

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

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Multi-step Registration Routes
Route::prefix('registration')->name('registration.')->group(function () {
    // Simple Multi-step Registration
    Route::get('/simple', [RegistrationController::class, 'showSimpleStep1'])->name('simple.step1');
    Route::post('/simple/step1', [RegistrationController::class, 'storeSimpleStep1'])->name('simple.step1.store');
    Route::get('/simple/step2', [RegistrationController::class, 'showSimpleStep2'])->name('simple.step2');
    Route::post('/simple/step2', [RegistrationController::class, 'storeSimpleStep2'])->name('simple.step2.store');
    Route::get('/simple/step3', [RegistrationController::class, 'showSimpleStep3'])->name('simple.step3');
    Route::post('/simple/step3', [RegistrationController::class, 'storeSimpleStep3'])->name('simple.step3.store');
    Route::get('/simple/confirm', [RegistrationController::class, 'confirmSimple'])->name('simple.confirm');
    Route::post('/simple/submit', [RegistrationController::class, 'submitSimple'])->name('simple.submit');
    Route::get('/simple/success', [RegistrationController::class, 'successSimple'])->name('simple.success');
    
    // Original Multi-step Registration
    Route::get('/step1', [RegistrationController::class, 'showStep1'])->name('step1');
    Route::post('/step1', [RegistrationController::class, 'storeStep1'])->name('step1.store');
    Route::get('/step2', [RegistrationController::class, 'showStep2'])->name('step2');
    Route::post('/step2', [RegistrationController::class, 'storeStep2'])->name('step2.store');
    Route::get('/step3', [RegistrationController::class, 'showStep3'])->name('step3');
    Route::post('/step3', [RegistrationController::class, 'storeStep3'])->name('step3.store');
    Route::get('/confirm', [RegistrationController::class, 'confirm'])->name('confirm');
    Route::post('/submit', [RegistrationController::class, 'submit'])->name('submit');
    Route::get('/success', [RegistrationController::class, 'success'])->name('success');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
    Route::get('/registrations/{registration}/download/{documentType}', [AdminRegistrationController::class, 'downloadDocument'])->name('registrations.download');
    Route::post('/registrations/{registration}/verify', [AdminRegistrationController::class, 'verify'])->name('registrations.verify');
    Route::post('/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');
});

Route::get('/registration', function () {
    return redirect()->route('registration.step1');
});
