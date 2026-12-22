<?php

declare(strict_types=1);

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::get('/members', [MemberController::class, 'index'])->name('members.index');
Route::controller(StepController::class)->group(function () {
    Route::get('/', 'index')->name('step.index');
    Route::get('/steps/back', 'back')->name('step.back');
    Route::get('/start-over', 'startOver')->name('step.startOver');
});

Route::get('/admin/panel', [AdminPanelController::class, 'index'])->name('admin.panel');
Route::get('/admin/login', [AdminAuthController::class, 'index'])->name('admin.login.index')->middleware('guest');
