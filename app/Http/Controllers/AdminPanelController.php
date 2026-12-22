<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;

class AdminPanelController extends Controller
{
    public function index(): RedirectResponse|Response
    {
        if (! Auth::check()) {
            return redirect(route('admin.login.index'));
        }

        return inertia('AdminPanel');
    }
}
