<?php

declare(strict_types=1);

namespace App\GraphQL\Validators;

use App\Validation\MemberRules;
use Illuminate\Validation\Rule;
use Nuwave\Lighthouse\Validation\Validator;

final class StepOneValidator extends Validator
{
    public function rules(): array
    {
        $rules = MemberRules::stepOne();
        $rules['email'][] = Rule::unique('members', 'email')
            ->ignore(session()->get('memberData.email'), 'email');

        return $rules;
    }

    public function messages(): array
    {
        return MemberRules::messages();
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'birthdate' => 'birthdate',
            'report_subject' => 'report subject',
            'country' => 'country',
            'phone' => 'phone',
            'email' => 'email',
        ];
    }
}
