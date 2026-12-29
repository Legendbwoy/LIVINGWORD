<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\PublicController;
use App\Services\Themes\ThemeActivationService;
use Illuminate\Support\Facades\Route;

// Public Ministry Website
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/programs', [PublicController::class, 'programs'])->name('programs');
Route::get('/programs/{slug}', [PublicController::class, 'programShow'])->name('programs.show');
Route::get('/themes', [PublicController::class, 'themes'])->name('themes');
Route::get('/highlights', [PublicController::class, 'highlights'])->name('highlights');
Route::get('/leaders', [PublicController::class, 'leaders'])->name('leaders');
Route::get('/sermons', [PublicController::class, 'sermons'])->name('sermons');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'sendContact'])->middleware('throttle:10,1')->name('contact.send');

// Authentication & Invitation-Only Activation
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');
    Route::get('/activate/{token}', [AuthController::class, 'showActivate'])->name('activate');
    Route::post('/activate/{token}', [AuthController::class, 'activate'])->middleware('throttle:10,1')->name('activate.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Member Portal (Strictly restricted to Member role; Staff/Admins use Admin Console)
Route::middleware(['auth', 'role:Member'])->group(function () {
    Route::get('/dashboard', [MemberPortalController::class, 'dashboard'])->name('member.dashboard');
    Route::get('/profile', [MemberPortalController::class, 'profile'])->name('member.profile');
    Route::put('/profile', [MemberPortalController::class, 'updateProfile'])->name('member.profile.update');
    Route::get('/portal/highlights', [MemberPortalController::class, 'highlights'])->name('member.highlights');
    Route::get('/portal/programs', [MemberPortalController::class, 'programs'])->name('member.programs');
    Route::get('/portal/sermons', [MemberPortalController::class, 'sermons'])->name('member.sermons');
    Route::post('/programs/{program}/register', [MemberPortalController::class, 'registerProgram'])->name('member.programs.register');

    Route::get('/meetings', [MemberPortalController::class, 'meetings'])->name('member.meetings');
    Route::get('/meetings/{meeting}/join', [MemberPortalController::class, 'joinMeeting'])->name('member.meetings.join');

    Route::get('/community/{conversation?}', [MemberPortalController::class, 'community'])->name('member.community');
    Route::get('/community/{conversation}/messages', [MemberPortalController::class, 'fetchMessages'])->name('member.community.messages');
    Route::post('/community/{conversation}/send', [MemberPortalController::class, 'sendMessage'])->name('member.community.send');
    Route::post('/community/direct/start', [MemberPortalController::class, 'startDirectMessage'])->name('member.community.direct');

    Route::get('/prayer-requests', [MemberPortalController::class, 'prayerRequests'])->name('member.prayer');
    Route::post('/prayer-requests', [MemberPortalController::class, 'storePrayerRequest'])->name('member.prayer.store');

    Route::get('/giving', [MemberPortalController::class, 'giving'])->name('member.giving');
    Route::get('/giving/receipts/{receipt}', [MemberPortalController::class, 'showReceipt'])->name('member.receipt');
    Route::get('/attendance', [MemberPortalController::class, 'attendance'])->name('member.attendance');
    Route::get('/attendance/checkin/{session}/{token}', [MemberPortalController::class, 'qrCheckin'])->name('member.attendance.qr');
});

// Administration & Leadership Console
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Super Administrator|Ministry Administrator|Membership Officer|Department Head|Content Manager|Program Coordinator|Finance Officer|Finance Approver|Prayer Team Leader|Group Moderator'])
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::middleware('permission:members.view')->group(function () {
            Route::get('/members', [AdminController::class, 'members'])->name('members');
            Route::get('/members/export', [AdminController::class, 'exportMembersCsv'])->name('members.export');
        });
        Route::post('/members', [AdminController::class, 'storeMember'])->middleware('permission:members.manage')->name('members.store');
        Route::put('/members/{member}', [AdminController::class, 'updateMember'])->middleware('permission:members.manage')->name('members.update');
        Route::delete('/members/{member}', [AdminController::class, 'destroyMember'])->middleware('permission:members.manage')->name('members.destroy');

        Route::middleware('permission:members.import')->group(function () {
            Route::get('/members/import', [AdminController::class, 'importMembersForm'])->name('members.import');
            Route::post('/members/import/preview', [AdminController::class, 'importMembersPreview'])->name('members.import.preview');
            Route::post('/members/import/commit', [AdminController::class, 'importMembersCommit'])->name('members.import.commit');
        });

        Route::post('/members/{member}/invite', [AdminController::class, 'inviteMember'])->middleware('permission:members.invite')->name('members.invite');
        Route::post('/invitations/{invitation}/revoke', [AdminController::class, 'revokeInvitation'])->middleware('permission:members.invite')->name('invitations.revoke');

        Route::get('/departments', [AdminController::class, 'departments'])->middleware('permission:departments.view')->name('departments');
        Route::post('/departments', [AdminController::class, 'storeDepartment'])->middleware('permission:departments.manage')->name('departments.store');
        Route::put('/departments/{department}', [AdminController::class, 'updateDepartment'])->middleware('permission:departments.manage')->name('departments.update');
        Route::delete('/departments/{department}', [AdminController::class, 'destroyDepartment'])->middleware('permission:departments.manage')->name('departments.destroy');
        Route::post('/leaders', [AdminController::class, 'storeLeader'])->middleware('permission:leaders.manage')->name('leaders.store');
        Route::put('/leaders/{leader}', [AdminController::class, 'updateLeader'])->middleware('permission:leaders.manage')->name('leaders.update');
        Route::delete('/leaders/{leader}', [AdminController::class, 'destroyLeader'])->middleware('permission:leaders.manage')->name('leaders.destroy');

        Route::middleware('permission:themes.manage')->group(function () {
            Route::get('/themes', [AdminController::class, 'themes'])->name('themes');
            Route::post('/themes', [AdminController::class, 'storeTheme'])->name('themes.store');
            Route::put('/themes/{theme}', [AdminController::class, 'updateTheme'])->name('themes.update');
            Route::delete('/themes/{theme}', [AdminController::class, 'destroyTheme'])->name('themes.destroy');
            Route::post('/themes/activate', [AdminController::class, 'activateCurrentTheme'])->name('themes.activate');
        });

        Route::middleware('permission:highlights.manage')->group(function () {
            Route::get('/highlights', [AdminController::class, 'highlights'])->name('highlights');
            Route::post('/highlights', [AdminController::class, 'storeHighlight'])->name('highlights.store');
            Route::put('/highlights/{highlight}', [AdminController::class, 'updateHighlight'])->name('highlights.update');
            Route::delete('/highlights/{highlight}', [AdminController::class, 'destroyHighlight'])->name('highlights.destroy');
        });

        Route::middleware('permission:programs.manage')->group(function () {
            Route::get('/programs', [AdminController::class, 'programs'])->name('programs');
            Route::post('/programs', [AdminController::class, 'storeProgram'])->name('programs.store');
            Route::put('/programs/{program}', [AdminController::class, 'updateProgram'])->name('programs.update');
            Route::delete('/programs/{program}', [AdminController::class, 'destroyProgram'])->name('programs.destroy');
            Route::post('/programs/{program}/media', [AdminController::class, 'storeProgramMedia'])->name('programs.media');
            Route::post('/programs/{program}/notify', [AdminController::class, 'notifyProgram'])->name('programs.notify');
            Route::delete('/program-media/{media}', [AdminController::class, 'destroyProgramMedia'])->name('programs.media.destroy');
        });

        Route::middleware('permission:attendance.manage')->group(function () {
            Route::get('/attendance', [AdminController::class, 'attendance'])->name('attendance');
            Route::post('/attendance', [AdminController::class, 'storeAttendanceSession'])->name('attendance.store');
            Route::put('/attendance/{session}', [AdminController::class, 'updateAttendanceSession'])->name('attendance.update');
            Route::delete('/attendance/{session}', [AdminController::class, 'destroyAttendanceSession'])->name('attendance.destroy');
            Route::post('/attendance/{session}/record', [AdminController::class, 'recordAttendance'])->name('attendance.record');
            Route::post('/attendance/{session}/qr', [AdminController::class, 'generateAttendanceQr'])->name('attendance.qr');
            Route::delete('/attendance-records/{record}', [AdminController::class, 'destroyAttendanceRecord'])->name('attendance.record.destroy');
        });

        Route::middleware('permission:sermons.manage')->group(function () {
            Route::get('/sermons', [AdminController::class, 'sermons'])->name('sermons');
            Route::post('/sermons', [AdminController::class, 'storeSermon'])->name('sermons.store');
            Route::put('/sermons/{sermon}', [AdminController::class, 'updateSermon'])->name('sermons.update');
            Route::delete('/sermons/{sermon}', [AdminController::class, 'destroySermon'])->name('sermons.destroy');
        });

        Route::middleware('permission:meetings.manage')->group(function () {
            Route::get('/meetings', [AdminController::class, 'meetings'])->name('meetings');
            Route::post('/meetings', [AdminController::class, 'storeMeeting'])->name('meetings.store');
            Route::get('/meetings/{meeting}/join', [AdminController::class, 'joinMeeting'])->name('meetings.join');
            Route::put('/meetings/{meeting}', [AdminController::class, 'updateMeeting'])->name('meetings.update');
            Route::post('/meetings/{meeting}/notify', [AdminController::class, 'notifyMeeting'])->name('meetings.notify');
            Route::delete('/meetings/{meeting}', [AdminController::class, 'destroyMeeting'])->name('meetings.destroy');
        });

        Route::middleware('permission:prayer.view_confidential')->group(function () {
            Route::get('/prayer-requests', [AdminController::class, 'prayerRequests'])->name('prayer');
            Route::patch('/prayer-requests/{prayerRequest}/status', [AdminController::class, 'updatePrayerStatus'])->name('prayer.status');
            Route::delete('/prayer-requests/{prayerRequest}', [AdminController::class, 'destroyPrayerRequest'])->name('prayer.destroy');
        });

        Route::middleware('permission:finance.reports')->group(function () {
            Route::get('/finance', [AdminController::class, 'finance'])->name('finance');
            Route::get('/finance/receipts/{receipt}', [MemberPortalController::class, 'showReceipt'])->name('finance.receipt');
        });
        Route::post('/finance', [AdminController::class, 'storePayment'])->middleware('permission:finance.record')->name('finance.store');
        Route::post('/finance/{payment}/approve', [AdminController::class, 'approvePayment'])->middleware('permission:finance.approve')->name('finance.approve');
        Route::delete('/finance/{payment}', [AdminController::class, 'destroyPayment'])->middleware('permission:finance.record')->name('finance.destroy');

        Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
        Route::post('/announcements', [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::put('/announcements/{announcement}', [AdminController::class, 'updateAnnouncement'])->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');

        Route::middleware('permission:settings.manage')->group(function () {
            Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
            Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
            Route::post('/settings/test-email', [AdminController::class, 'testEmail'])->name('settings.test-email');
            Route::post('/settings/test-sms', [AdminController::class, 'testSms'])->name('settings.test-sms');
        });
    });

// Lightweight REST API v1
Route::prefix('api/v1')->group(function () {
    Route::get('/themes/current', fn (ThemeActivationService $s) => response()->json(['data' => $s->currentActiveTheme()]));
    Route::get('/programs', fn () => response()->json(['data' => \App\Models\Program::upcoming()->get()]));
    Route::get('/sermons', fn () => response()->json(['data' => \App\Models\Sermon::publishedPublic()->latest('sermon_date')->get()]));
});
