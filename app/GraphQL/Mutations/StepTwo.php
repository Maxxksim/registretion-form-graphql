<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Enums\Step;
use App\Models\Member;
use App\Traits\UploadPhoto;
use GraphQL\Error\Error;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class StepTwo
{
    use UploadPhoto;

    public function __invoke(null $_, array $args, GraphQLContext $context): bool
    {
        $request = $context->request();
        $session = $request->session();
        $input = $args['input'];

        $member = Member::find($session->get('memberData')['id'] ?? null);

        if (! $member) {
            $session->invalidate();
            $session->regenerateToken();

            throw new Error(
                "We couldn't find your registration. Please, try to pass the first step again.",
                extensions: ['code' => 'REGISTRATION_NOT_FOUND'],
            );
        }

        $data = collect($input)->except('photo')->all();
        $data['path_to_photo'] = $this->uploadPhotoIfExists($input['photo'] ?? null, $member->path_to_photo);

        $member->update($data);

        $session->put('currentStep', Step::StepThree->value);

        return true;
    }
}
