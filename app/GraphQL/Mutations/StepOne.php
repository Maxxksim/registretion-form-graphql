<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Enums\Step;
use App\Models\Member;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class StepOne
{
    public function __invoke(null $_, array $args, GraphQLContext $context): bool
    {
        $member = Member::updateOrCreate(['email' => $args['input']['email']], $args['input']);
        $context->request()->session()->put(['currentStep' => Step::StepTwo->value, 'memberData' => $member->getAttributes()]);

        return true;
    }
}
