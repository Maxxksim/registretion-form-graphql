<?php

declare(strict_types=1);

namespace App\Validation;

use Illuminate\Validation\Rule;
use Symfony\Component\Intl\Countries;

class MemberRules
{
    public static function stepOne(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birthdate' => ['required', 'date', 'date_format:Y-m-d', 'before_or_equal:tomorrow'],
            'report_subject' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'phone:AUTO'],
            'country' => ['required', 'string', 'max:100', Rule::in(Countries::getNames('en'))],
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    public static function stepTwo(): array
    {
        return [
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'about_me' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'file', 'image', 'mimes:png,jpeg,webp', 'max:3072'],
        ];
    }

    public static function adminPanel(string $memberId): array
    {
        $rules = [
            ...self::stepOne(),
            ...self::stepTwo(),
            'is_visible' => ['required', 'boolean'],
        ];

        $rules = array_map(
            static fn (array $otherRules): array => ['sometimes', ...$otherRules],
            $rules
        );

        $rules['email'][] = Rule::unique('members', 'email')->ignore($memberId);

        return $rules;
    }

    public static function messages(): array
    {
        return [
            'phone.phone' => 'Please enter a valid phone number.',
            'country.in' => 'The selected country does not exist.',
        ];
    }
}
