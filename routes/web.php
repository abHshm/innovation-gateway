<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lang/{locale}', [HomeController::class, 'setLocale'])->name('lang');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Ideas (innovators manage their own; staff see everything)
    Route::resource('ideas', IdeaController::class);

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/projects/{project}/updates', [ProjectController::class, 'addUpdate'])->name('projects.updates.store');

    // Events (public to members) + registration
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::post('/events/{event}/register', [EventController::class, 'register'])->name('events.register');
    Route::delete('/events/{event}/register', [EventController::class, 'unregister'])->name('events.unregister');

    // Partners directory
    Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');

    // Reviewer + admin
    Route::middleware('role:admin,reviewer')->group(function () {
        Route::post('/ideas/{idea}/review', [ReviewController::class, 'store'])->name('ideas.review');
        Route::post('/ideas/{idea}/incubate', [ProjectController::class, 'storeFromIdea'])->name('ideas.incubate');
        Route::patch('/projects/{project}/stage', [ProjectController::class, 'updateStage'])->name('projects.stage');
        Route::post('/projects/{project}/partners', [ProjectController::class, 'attachPartner'])->name('projects.partners.attach');
        Route::delete('/projects/{project}/partners/{partner}', [ProjectController::class, 'detachPartner'])->name('projects.partners.detach');
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::get('/events/{event}/attendees', [EventController::class, 'attendees'])->name('events.attendees');

        Route::get('/partners/create', [PartnerController::class, 'create'])->name('partners.create');
        Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
        Route::get('/partners/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');
        Route::put('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');
        Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');

        Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
    });

    // Must come after /events/create so "create" is not read as an id.
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
});
