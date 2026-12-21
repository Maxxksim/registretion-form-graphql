<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Enums\Step;
use App\Models\Member;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class StepTwo
{
    public function __invoke(null $_, array $args, GraphQLContext $context): bool
    {

        return true;
    }
}
