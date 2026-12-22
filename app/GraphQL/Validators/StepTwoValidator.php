<?php

declare(strict_types=1);

namespace App\GraphQL\Validators;

use App\Validation\MemberRules;
use Nuwave\Lighthouse\Validation\Validator;

final class StepTwoValidator extends Validator
{
    public function rules(): array
    {
        return MemberRules::stepTwo();
    }

    public function attributes(): array
    {
        return [
            'company'     => 'company',
            'position'      => 'position',
            'about_me'      => 'about me',
            'photo'          => 'photo',
        ];
    }
}
