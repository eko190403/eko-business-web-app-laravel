<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Appointments
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index');
        Route::get('/create', [AppointmentController::class, 'create'])->name('create');
        Route::post('/', [AppointmentController::class, 'store'])->name('store');
        Route::get('/{appointment}', [AppointmentController::class, 'show'])->name('show');
        Route::post('/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('updateStatus');
        Route::post('/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('cancel');
        Route::delete('/{appointment}', [AppointmentController::class, 'destroy'])->name('destroy');
    });
    
    // Chat
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/create', [ChatController::class, 'create'])->name('create');
        Route::post('/', [ChatController::class, 'store'])->name('store');
        Route::get('/{conversation}', [ChatController::class, 'show'])->name('show');
        Route::post('/{conversation}/message', [ChatController::class, 'sendMessage'])->name('sendMessage');
        Route::get('/{conversation}/messages', [ChatController::class, 'getMessages'])->name('getMessages');
        Route::get('/unread/counts', [ChatController::class, 'getUnreadCounts'])->name('unreadCounts');
    });
    
    // Questionnaires
    Route::prefix('questionnaires')->name('questionnaires.')->group(function () {
        Route::get('/', [QuestionnaireController::class, 'index'])->name('index');
        Route::get('/{questionnaire}', [QuestionnaireController::class, 'show'])->name('show');
        Route::post('/{questionnaire}/submit', [QuestionnaireController::class, 'submit'])->name('submit');
        Route::get('/result/{answer}', [QuestionnaireController::class, 'result'])->name('result');
        
        // Admin/Staff only
        Route::middleware(['role:admin,staff'])->group(function () {
            Route::get('/{questionnaire}/results', [QuestionnaireController::class, 'results'])->name('results');
        });
        
        // Admin only
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/create/new', [QuestionnaireController::class, 'create'])->name('create');
            Route::post('/', [QuestionnaireController::class, 'store'])->name('store');
            Route::post('/{questionnaire}/toggle', [QuestionnaireController::class, 'toggleActive'])->name('toggleActive');
            Route::delete('/{questionnaire}', [QuestionnaireController::class, 'destroy'])->name('destroy');
        });
    });
    
    // User Management (Admin only)
    Route::middleware(['role:admin'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
    
    // Exports (Admin/Staff only)
    Route::middleware(['role:admin,staff'])->prefix('exports')->name('exports.')->group(function () {
        Route::get('/appointments/pdf', [ExportController::class, 'appointmentsPdf'])->name('appointments.pdf');
        Route::get('/appointments/excel', [ExportController::class, 'appointmentsExcel'])->name('appointments.excel');
        Route::get('/questionnaire/{questionnaire}/pdf', [ExportController::class, 'questionnaireResultsPdf'])->name('questionnaire.pdf');
        Route::get('/questionnaire/{questionnaire}/excel', [ExportController::class, 'questionnaireResultsExcel'])->name('questionnaire.excel');
    });
});
