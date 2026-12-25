<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\MyTeamController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StandingController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\TournamentMatchController;
use App\Http\Controllers\TournamentTeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

// Hanya untuk tamu (belum login).
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

// Harus login, semua level.
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/standings', [StandingController::class, 'index'])->name('standings.index');
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store']);
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings/{booking}/payments', [PaymentController::class, 'show'])->name('bookings.payments.show');
    Route::post('/bookings/{booking}/payments', [PaymentController::class, 'store'])->name('bookings.payments.store');
    Route::get('/payments/{payment}/proof', [PaymentController::class, 'proof'])->name('payments.proof');

    // Tim milik sendiri. Kepemilikan diperiksa di controller.
    Route::resource('my-teams', MyTeamController::class)->parameters(['my-teams' => 'team'])->except(['create', 'edit']);
    Route::post('/my-teams/{team}/players', [MyTeamController::class, 'storePlayer'])->name('my-teams.players.store');
    Route::delete('/my-teams/{team}/players/{player}', [MyTeamController::class, 'destroyPlayer'])->scopeBindings()->name('my-teams.players.destroy');
    Route::post('/my-teams/{team}/tournaments', [MyTeamController::class, 'register'])->name('my-teams.tournaments.store');
    Route::delete('/my-teams/{team}/tournaments/{tournament}', [MyTeamController::class, 'withdraw'])->name('my-teams.tournaments.destroy');

    // Harus login dan berlevel admin.
    Route::middleware('level:admin')->group(function () {
        Route::resource('bookings', BookingController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('payments', PaymentController::class)->only(['index', 'update']);
        Route::resource('venues', VenueController::class)->except('show');
        Route::resource('fields', FieldController::class)->except('show');
        Route::resource('facilities', FacilityController::class)->except('show');
        Route::resource('teams', TeamController::class)->except('show');
        Route::resource('players', PlayerController::class)->except('show');
        Route::resource('tournaments', TournamentController::class);
        Route::resource('tournaments.teams', TournamentTeamController::class)->only(['store', 'update', 'destroy']);
        Route::resource('tournaments.matches', TournamentMatchController::class)->only(['index', 'store', 'update'])->scoped();
        Route::delete('/tournaments/{tournament}/matches', [TournamentMatchController::class, 'destroy'])->name('tournaments.matches.destroy');
        Route::post('/tournaments/{tournament}/finish', [TournamentMatchController::class, 'finish'])->name('tournaments.finish');
        Route::resource('users', UserController::class)->except('show');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/bookings', [ReportController::class, 'bookings'])->name('reports.bookings');
    });
});
