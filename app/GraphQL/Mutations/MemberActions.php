<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Member;
use App\Traits\UploadPhoto;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

final readonly class MemberActions
{
    use UploadPhoto;

    public function switchVisibility(null $_, array $args): Member
    {
        $member = Member::find($args['id']);
        $member->is_visible = $args['is_visible'];
        $member->save();

        return $member;
    }

    public function delete(null $_, array $args): string
    {
        $member = Member::find($args['id']);

        if ($member->path_to_photo) {
            Storage::disk('public')->delete($member->path_to_photo);
        }
        $member->delete();

        return $args['id'];
    }

    public function update(null $_, array $args): Member
    {
        $input = $args['input'];

        $member = Member::find($input['id']);
        $data = Arr::except($input, ['photo']);
        $data['path_to_photo'] = $this->uploadPhotoIfExists($input['photo'], $member->path_to_photo);

        $member->update($data);

        return $member;
    }
}
