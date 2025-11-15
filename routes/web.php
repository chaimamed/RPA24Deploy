<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ShareController;
use App\Http\Controllers\Web\UserDashboardController;
use App\Http\Controllers\Web\Admin\AdminDashboardController;
use App\Http\Controllers\Web\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\Web\PcChangeRequestController;
use App\Http\Controllers\Web\ForumController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/downloads', [App\Http\Controllers\Web\DownloadController::class, 'index'])
    ->name('downloads');
Route::get('/downloads/{id}', [App\Http\Controllers\Web\DownloadController::class, 'download'])
    ->name('downloads.file');

Route::view('/help', 'help.index')->name('help');

Route::middleware('auth')->group(function () {
    // Share (owner)
    Route::post('/share/keys/{pack}/rotate', [ShareController::class, 'rotate'])->name('share.rotate');
    Route::post('/share/keys/{pack}/revoke', [ShareController::class, 'revoke'])->name('share.revoke');
    Route::post('/share/requests/{shareRequest}/approve', [ShareController::class, 'approve'])->name('share.approve');
    Route::post('/share/requests/{shareRequest}/reject',  [ShareController::class, 'reject'])->name('share.reject');
    Route::post('/share/slots/{slot}/reclaim', [ShareController::class, 'reclaim'])->name('share.reclaim');
    Route::post('/share/slots/{slot}/revoke', [ShareController::class, 'revokeSlot'])->name('share.revokeSlot');
    Route::post('/share/slots/{slot}/assign-me', [\App\Http\Controllers\Web\ShareController::class, 'assignMe'])->name('share.assignMe');
    Route::post('/share/submit-key',             [ShareController::class, 'submitKey'])->name('share.submitKey');
    Route::post('/share/requests/{shareRequest}/cancel', [ShareController::class, 'cancel'])->name('share.cancel');
    // User dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->middleware(['verified'])
        ->name('dashboard');

  
    // Safe fallback if any old links exist:
    Route::redirect('/profile', '/dashboard')->name('profile.show'); // keeps named route but goes to dashboard

    Route::get('/profile/edit', [\App\Http\Controllers\Web\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [\App\Http\Controllers\Web\ProfileController::class, 'update'])->name('profile.update');

    // User Requests (web)
    Route::post('/dashboard/requests/buy-license', [\App\Http\Controllers\Web\UserRequestController::class, 'buyLicense'])->name('userreq.buyLicense');
    Route::post('/dashboard/requests/buy-slots',   [\App\Http\Controllers\Web\UserRequestController::class, 'buySlots'])->name('userreq.buySlots');
    Route::post('/dashboard/requests/extend',      [\App\Http\Controllers\Web\UserRequestController::class, 'extend'])->name('userreq.extend');
    Route::post('/dashboard/requests/renew',       [\App\Http\Controllers\Web\UserRequestController::class, 'renew'])->name('userreq.renew');
    Route::post('/dashboard/requests/{adminRequest}/cancel', [\App\Http\Controllers\Web\UserRequestController::class, 'cancel'])->name('userreq.cancel');
    Route::post('/pc-change/{slot}/request', [PcChangeRequestController::class, 'request'])
        ->name('pcchange.request');

    Route::post('/pc-change/{pc}/approve', [PcChangeRequestController::class, 'approve'])
        ->name('pcchange.approve');

    Route::post('/pc-change/{pc}/reject', [PcChangeRequestController::class, 'reject'])
        ->name('pcchange.reject');

    Route::post('/pc-change/{slot}/cancel', [PcChangeRequestController::class, 'cancel'])
    ->name('pcchange.cancel');

    Route::post('/notifications/{notification}/dismiss', function (\App\Models\UserNotification $notification) {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->update(['is_read' => true]);
        return back();
    })->name('usernotif.dismiss')->middleware(['auth','verified']);

    // Admin dashboard
    Route::get('/admin', [AdminDashboardController::class, 'index'])
        ->middleware(['role:admin,superadmin'])
        ->name('admin.dashboard');

    Route::post('/admin/requests/{adminRequest}/approve', [AdminDashboardController::class, 'approve'])
    ->middleware(['role:admin,superadmin'])->name('admin.requests.approve');

    Route::post('/admin/requests/{adminRequest}/reject',  [AdminDashboardController::class, 'reject'])
        ->middleware(['role:admin,superadmin'])->name('admin.requests.reject');

    Route::post('/admin/transactions/expenses', [AdminDashboardController::class,'storeExpense'])
        ->name('admin.tx.expense.store');

    Route::post('/admin/users/{user}/toggle-block', [\App\Http\Controllers\Web\Admin\AdminUserController::class, 'toggleBlock'])
        ->name('admin.users.toggleBlock')
        ->middleware(['role:admin,superadmin']);


    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/superadmin', [SuperAdminDashboardController::class, 'index'])
            ->middleware(['role:superadmin'])
            ->name('superadmin.dashboard');

        Route::post('/superadmin/admins/create',  [SuperAdminDashboardController::class, 'createAdmin'])->name('superadmin.admins.create');
        Route::post('/superadmin/admins/{user}/delete', [SuperAdminDashboardController::class, 'deleteAdmin'])->name('superadmin.admins.delete');
        Route::post('/superadmin/admins/promote', [SuperAdminDashboardController::class, 'promoteUserToAdmin'])->name('superadmin.admins.promote');

        Route::get('/superadmin/export/users.csv', [SuperAdminDashboardController::class, 'exportUsersCsv'])->name('superadmin.export.users');
        Route::get('/superadmin/export/logs.csv',  [SuperAdminDashboardController::class, 'exportLogsCsv'])->name('superadmin.export.logs');
        Route::post('/superadmin/admins/{user}/rights', [SuperAdminDashboardController::class, 'updateRights'])->name('superadmin.admins.rights');

        Route::post('/superadmin/admins/{user}', [AdminDashboardController::class,'updateAdmin'])
            ->name('superadmin.admins.update');

        Route::post('/superadmin/packs/prices', [\App\Http\Controllers\Web\SuperAdmin\SuperAdminDashboardController::class, 'updatePackPrices'])
        ->name('superadmin.packs.prices');
    });
});

// Public forum viewing
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/{post}', [ForumController::class, 'show'])->name('forum.show');

// Authenticated forum actions
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::post('/forum/{post}/reply', [ForumController::class, 'reply'])->name('forum.reply');
    Route::delete('/forum/{post}', [ForumController::class, 'destroy'])->name('forum.destroy');
    Route::delete('/forum/replies/{reply}', [ForumController::class, 'destroyReply'])->name('forum.reply.destroy');
});

// Admin-only forum actions
Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::post('/forum/{post}/toggle-pin', [ForumController::class, 'togglePin'])->name('forum.togglePin');
    Route::post('/forum/{post}/toggle-solved', [ForumController::class, 'toggleSolved'])->name('forum.toggleSolved');
});

require __DIR__.'/auth.php';