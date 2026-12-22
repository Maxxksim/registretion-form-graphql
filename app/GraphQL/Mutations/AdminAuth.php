<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Traits\UploadPhoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class AdminAuth
{
    use UploadPhoto;

    public function __invoke(null $_, array $args, GraphQLContext $context): bool
    {
        if (! Auth::attempt([
            'username' => $args['input']['username'],
            'password' => $args['input']['password'],
        ])) {
            throw ValidationException::withMessages([
                'credentials' => 'The provided credentials do not match our records.',
            ]);
        }

        $context->request()->session()->regenerate();

        return true;
    }
}
