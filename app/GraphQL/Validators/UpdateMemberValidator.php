<?php

declare(strict_types=1);

namespace App\GraphQL\Validators;

use App\Validation\MemberRules;
use Nuwave\Lighthouse\Validation\Validator;

final class UpdateMemberValidator extends Validator
{
    public function rules(): array
    {
        return MemberRules::adminPanel($this->arg('id'));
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
            'company' => 'company',
            'position' => 'position',
            'about_me' => 'about me',
            'photo' => 'photo',
        ];
    }

    public function messages(): array
    {
        return MemberRules::messages();
    }
}
