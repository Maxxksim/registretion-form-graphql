<?php

declare(strict_types=1);

namespace App\GraphQL\Directives;

use GraphQL\Error\Error;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Schema\Values\FieldValue;
use Nuwave\Lighthouse\Support\Contracts\FieldMiddleware;

final class OrderStepsDirective extends BaseDirective implements FieldMiddleware
{
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
directive @orderSteps(step: Int!) on FIELD_DEFINITION
GRAPHQL;
    }

    public function handleField(FieldValue $fieldValue): void
    {
        $requiredStep = $this->directiveArgValue('step');

        $fieldValue->wrapResolver(fn (callable $resolver) => function (...$args) use ($resolver, $requiredStep) {
            if (session('currentStep') !== $requiredStep) {
                throw new Error('This step is not available');
            }

            return $resolver(...$args);
        });
    }
}
