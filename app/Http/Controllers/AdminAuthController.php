<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;

class AdminAuthController extends Controller
{
    public function index(): Response
    {
        return inertia('AdminAuth');
    }
}