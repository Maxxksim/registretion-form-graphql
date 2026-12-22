<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Step;
use Illuminate\Http\RedirectResponse;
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

    public function back(Request $request): RedirectResponse
    {
        if ($request->session()->get('currentStep') === Step::StepTwo->value) {
            $request->session()->put('currentStep', Step::StepOne->value);
        }

        return to_route('step.index');
    }

    public function startOver(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('step.index');
    }
}
