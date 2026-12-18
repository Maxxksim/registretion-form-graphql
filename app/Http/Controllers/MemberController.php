<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Response;

class MemberController extends Controller
{
    public function index(): Response
    {
        return inertia('Members');
    }
}
