<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DispatcherController;
use App\Http\Controllers\BrigadeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\UserController;

// Публичные маршруты
Route::get('/', [HomeController::class, 'index'])->name('home');

// Маршруты аутентификации
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Маршруты для авторизованных пользователей
Route::middleware(['auth'])->group(function () {

    // Маршруты для заявок
    Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::get('/user/applications', [ApplicationController::class, 'getUserApplications'])->name('user.applications');

    // Маршруты для чата
    Route::get('/chat/{applicationId}', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/read/{applicationId}', [ChatController::class, 'markAsRead'])->name('chat.read');

    // Профиль пользователя
    Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');

    // API маршруты для заявок
    Route::get('/api/applications/{id}', [ApplicationController::class, 'getApiData'])->name('api.applications.show');
});

// Маршруты для диспетчера
Route::middleware(['auth', 'dispatcher'])->prefix('dispatcher')->name('dispatcher.')->group(function () {
    // Редирект с /dispatcher на /dispatcher/dashboard
    Route::get('/', function() {
        return redirect()->route('dispatcher.dashboard');
    });

    // ===== ДАШБОРД =====
    Route::get('/dashboard', [DispatcherController::class, 'dashboard'])->name('dashboard');

    // ===== УПРАВЛЕНИЕ ЗАЯВКАМИ =====
    Route::get('/applications', [DispatcherController::class, 'getApplications'])->name('applications');
    Route::get('/applications/critical', [DispatcherController::class, 'getCriticalApplications'])->name('applications.critical');
    Route::get('/applications/{id}', [DispatcherController::class, 'showApplication'])->name('applications.view');
    Route::get('/applications/{id}/data', [DispatcherController::class, 'getApplication'])->name('applications.data');
    Route::post('/applications/{id}/status', [DispatcherController::class, 'updateApplicationStatus'])->name('applications.status');
    Route::post('/applications/{id}/assign', [DispatcherController::class, 'assignBrigade'])->name('applications.assign');
    Route::post('/applications/{id}/unassign', [DispatcherController::class, 'unassignBrigade'])->name('applications.unassign');
    Route::post('/applications/{id}/complete', [DispatcherController::class, 'completeApplication'])->name('applications.complete');

    // ===== УПРАВЛЕНИЕ БРИГАДАМИ =====
    Route::get('/brigades', [DispatcherController::class, 'brigades'])->name('brigades');
    Route::get('/brigades/list', [DispatcherController::class, 'getBrigades'])->name('brigades.list');
    Route::get('/brigades/status', [DispatcherController::class, 'getBrigadeStatuses'])->name('brigades.status');
    Route::get('/brigades/{id}', [DispatcherController::class, 'getBrigade'])->name('brigades.get');
    Route::post('/brigades', [DispatcherController::class, 'storeBrigade'])->name('brigades.store');
    Route::put('/brigades/{id}', [DispatcherController::class, 'updateBrigade'])->name('brigades.update');
    Route::delete('/brigades/{id}', [DispatcherController::class, 'deleteBrigade'])->name('brigades.destroy');
    Route::post('/brigades/{id}/location', [DispatcherController::class, 'updateBrigadeLocation'])->name('brigades.location');

    // ===== ЧАТ С ПОЛЬЗОВАТЕЛЯМИ =====
    Route::get('/chat', [DispatcherController::class, 'chat'])->name('chat');
    Route::get('/chat/active', [DispatcherController::class, 'getActiveChats'])->name('chat.active');
    Route::get('/chat/{applicationId}/messages', [DispatcherController::class, 'getChatMessages'])->name('chat.messages');
    Route::post('/chat/send', [DispatcherController::class, 'sendMessage'])->name('chat.send');

    // ===== ОТЧЕТЫ =====
    Route::get('/reports', [DispatcherController::class, 'reports'])->name('reports');
    Route::get('/reports/stats', [DispatcherController::class, 'getReportStats'])->name('reports.stats');
    Route::get('/reports/generate', [DispatcherController::class, 'generateReport'])->name('reports.generate');
});

// Маршруты для администратора
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Редирект с /admin на /admin/dashboard
    Route::get('/', function() {
        return redirect()->route('admin.dashboard');
    });

    // Дашборд
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ===== УПРАВЛЕНИЕ ПОЛЬЗОВАТЕЛЯМИ =====
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/list', [AdminController::class, 'getUsers'])->name('users.list');
    Route::get('/users/{id}', [AdminController::class, 'getUser'])->name('users.get');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // ===== УПРАВЛЕНИЕ ЗАЯВКАМИ =====
    Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
    Route::get('/applications/list', [AdminController::class, 'getApplications'])->name('applications.list');
    Route::get('/applications/{id}', [AdminController::class, 'getApplication'])->name('applications.get');
    Route::put('/applications/{id}', [AdminController::class, 'updateApplication'])->name('applications.update');
    Route::delete('/applications/{id}', [AdminController::class, 'deleteApplication'])->name('applications.delete');

    // ===== УПРАВЛЕНИЕ БРИГАДАМИ =====
    Route::get('/brigades/list', [AdminController::class, 'getBrigades'])->name('brigades.list');

    // ===== ОТЧЕТЫ И СТАТИСТИКА =====
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/stats', [AdminController::class, 'getReportStats'])->name('reports.stats');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');

    // ===== НАСТРОЙКИ СИСТЕМЫ =====
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');

    // ===== ТИПЫ АВАРИЙ =====
    Route::get('/emergency-types', [AdminController::class, 'getEmergencyTypes'])->name('emergency-types.list');
    Route::post('/emergency-types', [AdminController::class, 'storeEmergencyType'])->name('emergency-types.store');
    Route::put('/emergency-types/{id}', [AdminController::class, 'updateEmergencyType'])->name('emergency-types.update');
    Route::delete('/emergency-types/{id}', [AdminController::class, 'deleteEmergencyType'])->name('emergency-types.delete');

    // ===== СИСТЕМНЫЕ ОПЕРАЦИИ =====
    Route::post('/system/backup', [AdminController::class, 'createBackup'])->name('system.backup');
    Route::get('/system/backups', [AdminController::class, 'getBackups'])->name('system.backups');
    Route::post('/system/restore', [AdminController::class, 'restoreBackup'])->name('system.restore');
    Route::post('/system/clear-cache', [AdminController::class, 'clearCache'])->name('system.clear-cache');
    Route::get('/system/logs', [AdminController::class, 'getLogs'])->name('system.logs');
});
