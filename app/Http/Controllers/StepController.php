<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Step;
use Illuminate\Http\Request;
use Inertia\Response;

class StepController extends Controller
{
    public function index(Request $request): Response
    {
        $step = Step::tryFrom((int) $request->session()->get('currentStep')) ?? Step::StepOne;

        $request->session()->put('currentStep', $step->value);

        return inertia($step->name);
    }
}
