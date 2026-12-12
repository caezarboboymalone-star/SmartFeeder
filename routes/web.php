<?php

use App\Http\Controllers\AIFeedPredictionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedingHistoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\IoTMonitoringController;
use App\Http\Controllers\ManualFeedingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// ==========================================
// GUEST ROUTES
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'showLogin']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// ==========================================
// PROTECTED ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // DASHBOARD
    // ======================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ======================================
    // MANUAL FEEDING
    // ======================================

    Route::get('/manual-feeding', [ManualFeedingController::class, 'index'])
        ->name('manual-feeding.index');

    Route::post('/feeding/manual', [ManualFeedingController::class, 'feed'])
        ->name('feeding.manual');

    // ======================================
    // FEED INVENTORY & AI
    // ======================================

    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    // Add feed refill
    Route::post('/inventory/refill', [InventoryController::class, 'refill'])
        ->name('inventory.refill');


    // Existing AI prediction page
    Route::get(
        '/ai-feed-prediction',
        [AIFeedPredictionController::class, 'index']
    )->name('ai-feed-prediction.index');

    // ======================================
    // IOT MONITORING
    // ======================================

    Route::get('/iot-monitoring', [IoTMonitoringController::class, 'index'])
        ->name('iot-monitoring.index');

    // ======================================
    // FEEDING HISTORY
    // ======================================

    Route::get('/feeding-history', [FeedingHistoryController::class, 'index'])
        ->name('feeding-history.index');

    // ======================================
    // REPORTS
    // ======================================

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // ======================================
    // NOTIFICATIONS
    // ======================================

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    // Automatic notification polling
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])
        ->name('notifications.poll');

    // Mark one notification as read
    Route::patch(
        '/notifications/{id}/read',
        [NotificationController::class, 'markAsRead']
    )->name('notifications.read');

    // Mark all notifications as read
    Route::patch(
        '/notifications/read-all',
        [NotificationController::class, 'markAllAsRead']
    )->name('notifications.read-all');

    // ======================================
    // SETTINGS
    // ======================================

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    // PROFILE SETTINGS
    Route::get('/settings/profile', [SettingsController::class, 'profile'])
        ->name('settings.profile');

    Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])
        ->name('settings.profile.update');

    // CHANGE PASSWORD
    Route::get('/settings/password', [SettingsController::class, 'password'])
        ->name('settings.password');

    Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])
        ->name('settings.password.update');

    // DEVICE SETTINGS
    Route::get('/settings/device', [SettingsController::class, 'device'])
        ->name('settings.device');

    Route::patch(
        '/settings/device/{device_id}',
        [SettingsController::class, 'updateDevice']
    )->name('settings.device.update');

    // SYSTEM PREFERENCES
    Route::get('/settings/preferences', [SettingsController::class, 'preferences'])
        ->name('settings.preferences');

    Route::patch(
        '/settings/preferences',
        [SettingsController::class, 'updatePreferences']
    )->name('settings.preferences.update');

});
