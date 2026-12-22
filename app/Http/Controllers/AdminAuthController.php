<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Response;

class AdminAuthController extends Controller
{
    public function index(): Response
    {
        return inertia('AdminAuth');
    }
}
