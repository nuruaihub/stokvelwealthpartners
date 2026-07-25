<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ContributionsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\LoansController;
use App\Http\Controllers\VouchersController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ActivitiesFeedController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\StokvelSwitchController;
use App\Http\Controllers\StokvelJoinCreateController;
use App\Http\Controllers\StokvelCycleController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminStokvelsController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Admin\AdminAnnouncementsController;
use App\Http\Controllers\Admin\AdminResourcesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        $user = User::find(Auth::user()->id);

        if ($user) {
            if ($user->is_superadmin || $user->email === 'superadmin@stokvelwealthpartners.com') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('dashboard');
        }
    }

    return redirect()->route('login');
})->name('index');

// Onboarding routes (auth required, no onboarding check)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding');
    Route::post('/onboarding/validate-code', [OnboardingController::class, 'validateInvitationCode']);
    Route::post('/onboarding/join', [OnboardingController::class, 'joinStokvel'])->name('onboarding.join');
    Route::post('/onboarding/create', [OnboardingController::class, 'createStokvel'])->name('onboarding.create');
});

// Public Marketplace Routes
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/marketplace/{id}', [MarketplaceController::class, 'show'])->name('marketplace.show');
Route::post('/marketplace/{id}/join', [MarketplaceController::class, 'submitJoinRequest'])->name('marketplace.join');

// Protected routes (require completed onboarding & approved public status)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'onboarding.complete',
    'public.approved',
])->group(function () {
    // Waiting for verification route for pending public stokvels
    Route::get('/stokvels/waiting-confirmation', function () {
        $user = auth()->user();
        $membership = \App\Helpers\PermissionHelper::getActiveMembership($user);
        $stokvel = $membership?->stokvel;

        return Inertia::render('Stokvels/WaitingConfirmation', [
            'stokvel' => $stokvel,
        ]);
    })->name('stokvels.waiting-confirmation');

    // Join Requests & Voting / Discussion
    Route::post('/join-requests/{id}/approve', [JoinRequestController::class, 'approve'])->name('join-requests.approve');
    Route::post('/join-requests/{id}/reject', [JoinRequestController::class, 'reject'])->name('join-requests.reject');
    Route::post('/join-requests/{id}/vote', [JoinRequestController::class, 'vote'])->name('join-requests.vote');
    Route::post('/join-requests/{id}/comment', [JoinRequestController::class, 'comment'])->name('join-requests.comment');

    // Stokvel Public Visibility Settings Update
    Route::post('/stokvels/public-settings', [DashboardController::class, 'updatePublicSettings'])->name('stokvels.public-settings');

    // Stokvel Switcher
    Route::post('/stokvels/switch', [StokvelSwitchController::class, 'switch'])->name('stokvels.switch');

    // Financial Year / Cycle Management
    Route::get('/stokvels/cycles', [StokvelCycleController::class, 'index'])->name('stokvels.cycles.index');
    Route::post('/stokvels/cycles', [StokvelCycleController::class, 'store'])->name('stokvels.cycles.store');
    Route::post('/stokvels/cycles/switch', [StokvelCycleController::class, 'switchContext'])->name('stokvels.cycles.switch');

    // Dedicated Join or Create Stokvel Routes
    Route::get('/stokvels/join-or-create', [StokvelJoinCreateController::class, 'index'])->name('stokvels.join-or-create');
    Route::post('/stokvels/join-or-create/validate-code', [StokvelJoinCreateController::class, 'validateInvitationCode'])->name('stokvels.join-or-create.validate-code');
    Route::post('/stokvels/join-or-create/join', [StokvelJoinCreateController::class, 'joinStokvel'])->name('stokvels.join-or-create.join');
    Route::post('/stokvels/join-or-create/create', [StokvelJoinCreateController::class, 'createStokvel'])->name('stokvels.join-or-create.create');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/members', [MembersController::class, 'index'])->name('members');
    Route::get('/members/create', [MembersController::class, 'create'])->name('members.create');
    Route::post('/members', [MembersController::class, 'store'])->name('members.store');
    Route::get('/members/{id}', [MembersController::class, 'show'])->name('members.show');
    Route::post('/members/generate-id', [MembersController::class, 'generateId'])->name('members.generate-id');

    Route::get('/loans', [LoansController::class, 'index'])->name('loans');
    Route::post('/loans', [LoansController::class, 'store'])->name('loans.store');
    Route::post('/loans/payment', [LoansController::class, 'payment'])->name('loans.payment');
    Route::post('/loans/request', [LoansController::class, 'requestLoan'])->name('loans.request');
    Route::post('/loans/requests/{id}/approve', [LoansController::class, 'approveLoanRequest'])->name('loans.requests.approve');
    Route::post('/loans/requests/{id}/reject', [LoansController::class, 'rejectLoanRequest'])->name('loans.requests.reject');

    Route::get('/contributions', [ContributionsController::class, 'index'])->name('contributions');
    Route::post('/contributions', [ContributionsController::class, 'store'])->name('contributions.store');
    Route::put('/contributions/{contribution}', [ContributionsController::class, 'update'])->name('contributions.update');
    Route::delete('/contributions/{contribution}', [ContributionsController::class, 'destroy'])->name('contributions.destroy');

    Route::get('/vouchers', [VouchersController::class, 'index'])->name('vouchers');
    Route::post('/vouchers', [VouchersController::class, 'store'])->name('vouchers.store');
    Route::post('/vouchers/{voucher}/redeem', [VouchersController::class, 'redeem'])->name('vouchers.redeem');
    Route::put('/vouchers/{voucher}', [VouchersController::class, 'update'])->name('vouchers.update');
    Route::delete('/vouchers/{voucher}', [VouchersController::class, 'destroy'])->name('vouchers.destroy');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::post('/analytics/ai-insights', [AnalyticsController::class, 'getAIInsights'])->name('analytics.ai');

    Route::get('/activities', [ActivitiesFeedController::class, 'index'])->name('activities');
    Route::post('/activities', [ActivitiesFeedController::class, 'store'])->name('activities.store');
    Route::post('/activities/{post}/like', [ActivitiesFeedController::class, 'like'])->name('activities.like');
    Route::post('/activities/{post}/comment', [ActivitiesFeedController::class, 'comment'])->name('activities.comment');
    Route::delete('/activities/{post}', [ActivitiesFeedController::class, 'destroy'])->name('activities.destroy');

    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
    Route::post('/assistant/chat', [AssistantController::class, 'chat'])->name('assistant.chat');
    Route::get('/resources', [ResourcesController::class, 'index'])->name('resources');
    Route::post('/resources', [ResourcesController::class, 'store'])->name('resources.store');
    Route::get('/resources/{resource}/download', [ResourcesController::class, 'download'])->name('resources.download');
    Route::delete('/resources/{resource}', [ResourcesController::class, 'destroy'])->name('resources.destroy');

    Route::get('/events', [EventsController::class, 'index'])->name('events');
    Route::post('/events', [EventsController::class, 'store'])->name('events.store');
    Route::post('/events/{event}/rsvp', [EventsController::class, 'rsvp'])->name('events.rsvp');
    Route::put('/events/{event}', [EventsController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventsController::class, 'destroy'])->name('events.destroy');
    Route::get('/events/{event}/attendees', [EventsController::class, 'attendees'])->name('events.attendees');

    Route::get('/announcements', [AnnouncementsController::class, 'index'])->name('announcements');
    Route::post('/announcements', [AnnouncementsController::class, 'store'])->name('announcements.store');
    Route::put('/announcements/{announcement}', [AnnouncementsController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementsController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
    Route::post('/assistant/send', [AssistantController::class, 'sendMessage'])->name('assistant.send');
    Route::post('/assistant/clear', [AssistantController::class, 'clearChat'])->name('assistant.clear');

    Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications');
    Route::get('/notifications/recent', [NotificationsController::class, 'getRecent'])->name('notifications.recent');
    Route::post('/notifications/{notification}/read', [NotificationsController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationsController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{notification}', [NotificationsController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/clear-read', [NotificationsController::class, 'destroyAll'])->name('notifications.clearRead');
});

// Admin CMS routes (Superadmin only)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin',
])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/stokvels', [AdminStokvelsController::class, 'index'])->name('stokvels');
    Route::get('/stokvels/{stokvel}', [AdminStokvelsController::class, 'show'])->name('stokvels.show');
    Route::post('/stokvels/{stokvel}/toggle-status', [AdminStokvelsController::class, 'toggleStatus'])->name('stokvels.toggle-status');
    Route::post('/stokvels/{stokvel}/approve-public', [AdminStokvelsController::class, 'approvePublic'])->name('stokvels.approve-public');
    Route::post('/stokvels/{stokvel}/reject-public', [AdminStokvelsController::class, 'rejectPublic'])->name('stokvels.reject-public');

    Route::get('/users', [AdminUsersController::class, 'index'])->name('users');
    Route::get('/users/{user}', [AdminUsersController::class, 'show'])->name('users.show');

    Route::get('/announcements', [AdminAnnouncementsController::class, 'index'])->name('announcements');
    Route::post('/announcements', [AdminAnnouncementsController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AdminAnnouncementsController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/resources', [AdminResourcesController::class, 'index'])->name('resources');
    Route::post('/resources', [AdminResourcesController::class, 'store'])->name('resources.store');
    Route::delete('/resources/{resource}', [AdminResourcesController::class, 'destroy'])->name('resources.destroy');
});
