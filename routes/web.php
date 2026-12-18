<?php

declare(strict_types=1);

use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StepController::class, 'index'])->name('step.index');
