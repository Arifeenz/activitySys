<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes (All Role)
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Calendar Routes
    Route::get('/calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [App\Http\Controllers\CalendarController::class, 'events'])->name('calendar.events');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users/import', [App\Http\Controllers\Admin\UserController::class, 'showImportForm'])->name('users.import');
        Route::post('/users/import', [App\Http\Controllers\Admin\UserController::class, 'import'])->name('users.import.post');
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
        
        // Attendance (Admin Verification)
        Route::get('attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/{activity}', [App\Http\Controllers\Admin\AttendanceController::class, 'show'])->name('attendance.show');
        Route::post('attendance/{activity}', [App\Http\Controllers\Admin\AttendanceController::class, 'store'])->name('attendance.store');
        Route::post('attendance/{activity}/user', [App\Http\Controllers\Admin\AttendanceController::class, 'addInterestedUser'])->name('attendance.add_user');
        Route::delete('attendance/{activity}/user/{user}', [App\Http\Controllers\Admin\AttendanceController::class, 'removeUser'])->name('attendance.remove_user');

        // Activity Resource
        Route::resource('activities', App\Http\Controllers\Admin\ActivityController::class);

        // Team Management
        Route::resource('teams', App\Http\Controllers\Admin\TeamController::class);
        Route::post('teams/{team}/members', [App\Http\Controllers\Admin\TeamController::class, 'addMember'])->name('teams.members.add');
        Route::delete('teams/{team}/members/{user}', [App\Http\Controllers\Admin\TeamController::class, 'removeMember'])->name('teams.members.remove');
        Route::post('teams/{team}/members/{user}/promote', [App\Http\Controllers\Admin\TeamController::class, 'setLeader'])->name('teams.members.promote');

        // Assessment Rounds
        Route::resource('assessment_rounds', App\Http\Controllers\Admin\AssessmentRoundController::class);

        // Reports
        Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/activity', [App\Http\Controllers\Admin\ReportController::class, 'exportActivity'])->name('reports.activity');
        Route::post('/reports/activity/pdf', [App\Http\Controllers\Admin\ReportController::class, 'exportActivityPdf'])->name('reports.activity.pdf');
        Route::post('/reports/round', [App\Http\Controllers\Admin\ReportController::class, 'exportRound'])->name('reports.round');
        Route::post('/reports/round/pdf', [App\Http\Controllers\Admin\ReportController::class, 'exportRoundPdf'])->name('reports.round.pdf');
        
        // Detailed Summaries
        Route::get('/reports/by-team-group', [App\Http\Controllers\Admin\ReportController::class, 'summaryByTeamGroup'])->name('reports.team_group');
        Route::get('/reports/by-work-group', [App\Http\Controllers\Admin\ReportController::class, 'summaryByWorkGroup'])->name('reports.work_group');
        Route::get('/reports/user/{user}', [App\Http\Controllers\Admin\ReportController::class, 'userHistory'])->name('reports.user_history');
    });

    // Leader Routes
    Route::middleware(['role:leader'])->prefix('leader')->name('leader.')->group(function () {
        Route::get('/team', [App\Http\Controllers\Leader\LeaderController::class, 'myTeam'])->name('team');
        Route::get('/activities', [App\Http\Controllers\Leader\LeaderController::class, 'activities'])->name('activities');
        Route::get('/attendance', [App\Http\Controllers\Leader\LeaderController::class, 'attendance'])->name('attendance');
        Route::get('/attendance/{activity}', [App\Http\Controllers\Leader\LeaderController::class, 'showAttendance'])->name('attendance.show');
        Route::post('/attendance/{activity}', [App\Http\Controllers\Leader\LeaderController::class, 'storeAttendance'])->name('attendance.store');
    });

    // User Routes
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
        // Route::get('/profile', [App\Http\Controllers\User\ProfileController::class, 'show'])->name('profile'); // Moved to global
        Route::get('/activities', [App\Http\Controllers\User\ActivityController::class, 'index'])->name('activities');
    });
});
