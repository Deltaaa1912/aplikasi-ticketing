<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTicketController;
use App\Http\Controllers\TicketMessageController;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\PortalSettingController;

// PUBLIC REPORTER PORTAL (Tanpa Login / Guest Access)
Route::get('/', [PublicTicketController::class, 'index'])->name('public.ticket.index');
Route::get('/lapor', [PublicTicketController::class, 'index'])->name('public.ticket.form');
Route::post('/lapor-tiket', [PublicTicketController::class, 'store'])->name('public.ticket.store');
Route::get('/cek-tiket/{ticket_number?}', [PublicTicketController::class, 'checkStatus'])->name('public.ticket.check');
Route::get('/riwayat-tiket/{user_id?}', [PublicTicketController::class, 'getHistory'])->name('public.ticket.history');
Route::post('/rating-tiket', [PublicTicketController::class, 'submitFeedback'])->name('public.ticket.feedback');
Route::get('/public/tickets/{id}/messages', [TicketMessageController::class, 'index'])->name('public.ticket.messages.index');
Route::post('/public/tickets/{id}/messages', [TicketMessageController::class, 'store'])->name('public.ticket.messages.store');
Route::put('/public/tickets/{id}/messages/{msgId}', [TicketMessageController::class, 'update'])->name('public.ticket.messages.update');
Route::delete('/public/tickets/{id}/messages/{msgId}', [TicketMessageController::class, 'destroy'])->name('public.ticket.messages.destroy');

// GUEST ROUTES (Authentication Login Page)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// PROTECTED ROUTES (Requires Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/admin/portal-setting', [PortalSettingController::class, 'update'])->name('admin.portal-setting.update');

    // Tiket
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/active-list', [TicketController::class, 'activeList'])->name('tickets.activeList');
    Route::get('/tickets/broadcast-pool', [TicketController::class, 'broadcastPool'])->name('tickets.broadcastPool');
    Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::post('/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus');
    Route::post('/tickets/{id}/accept-task', [TicketController::class, 'acceptTask'])->name('tickets.acceptTask');
    Route::post('/tickets/{id}/claim-task', [TicketController::class, 'claimTask'])->name('tickets.claimTask');
    Route::get('/tickets/{id}/messages', [TicketMessageController::class, 'index'])->name('tickets.messages.index');
    Route::post('/tickets/{id}/messages', [TicketMessageController::class, 'store'])->name('tickets.messages.store');
    Route::put('/tickets/{id}/messages/{msgId}', [TicketMessageController::class, 'update'])->name('tickets.messages.update');
    Route::delete('/tickets/{id}/messages/{msgId}', [TicketMessageController::class, 'destroy'])->name('tickets.messages.destroy');

    // Knowledge Base / Knowledge Management
    Route::prefix('knowledge')->name('knowledge.')->group(function () {
        Route::get('/', [KnowledgeController::class, 'index'])->name('index');
        Route::post('/', [KnowledgeController::class, 'store'])->name('store');
        Route::get('/review', [KnowledgeController::class, 'reviewIndex'])->name('review');
        Route::get('/{id}', [KnowledgeController::class, 'show'])->name('show');
        Route::put('/{id}', [KnowledgeController::class, 'update'])->name('update');
        Route::delete('/{id}', [KnowledgeController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/approve', [KnowledgeController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [KnowledgeController::class, 'reject'])->name('reject');
        Route::post('/{id}/helpful', [KnowledgeController::class, 'markHelpful'])->name('helpful');
    });

    // Master Data
    Route::prefix('master-data')->name('master-data.')->group(function () {
        Route::get('/', [MasterDataController::class, 'index'])->name('index');
        
        // Departments
        Route::post('/department', [MasterDataController::class, 'storeDepartment'])->name('department.store');
        Route::put('/department/{id}', [MasterDataController::class, 'updateDepartment'])->name('department.update');
        Route::delete('/department/{id}', [MasterDataController::class, 'destroyDepartment'])->name('department.destroy');
        
        // Users
        Route::post('/user', [MasterDataController::class, 'storeUser'])->name('user.store');
        Route::put('/user/{id}', [MasterDataController::class, 'updateUser'])->name('user.update');
        Route::post('/user/{id}/reset-password', [MasterDataController::class, 'resetUserPassword'])->name('user.reset-password');
        Route::delete('/user/{id}', [MasterDataController::class, 'destroyUser'])->name('user.destroy');

        // Apps
        Route::post('/app', [MasterDataController::class, 'storeApp'])->name('app.store');
        Route::put('/app/{id}', [MasterDataController::class, 'updateApp'])->name('app.update');
        Route::delete('/app/{id}', [MasterDataController::class, 'destroyApp'])->name('app.destroy');

        // Features
        Route::post('/feature', [MasterDataController::class, 'storeFeature'])->name('feature.store');
        Route::put('/feature/{id}', [MasterDataController::class, 'updateFeature'])->name('feature.update');
        Route::delete('/feature/{id}', [MasterDataController::class, 'destroyFeature'])->name('feature.destroy');

        // Categories
        Route::post('/category', [MasterDataController::class, 'storeCategory'])->name('category.store');
        Route::put('/category/{id}', [MasterDataController::class, 'updateCategory'])->name('category.update');
        Route::delete('/category/{id}', [MasterDataController::class, 'destroyCategory'])->name('category.destroy');

        // SLA
        Route::post('/sla', [MasterDataController::class, 'storeSla'])->name('sla.store');
        Route::put('/sla/{id}', [MasterDataController::class, 'updateSla'])->name('sla.update');
        Route::delete('/sla/{id}', [MasterDataController::class, 'destroySla'])->name('sla.destroy');

        // PIC
        Route::post('/pic', [MasterDataController::class, 'storePic'])->name('pic.store');
        Route::put('/pic/{id}', [MasterDataController::class, 'updatePic'])->name('pic.update');
        Route::delete('/pic/{id}', [MasterDataController::class, 'destroyPic'])->name('pic.destroy');
    });

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/update', [ProfileController::class, 'updateProfile'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
        Route::post('/toggle-online', [ProfileController::class, 'toggleOnline'])->name('toggle-online');
    });
});
