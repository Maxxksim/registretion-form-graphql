<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;

trait UploadPhoto
{
    public function uploadPhotoIfExists(?UploadedFile $newPhoto, ?string $oldPathToPhoto): ?string
    {
        if (! $newPhoto) {
            return $oldPathToPhoto;
        }

        $newPath = Image::fromUpload($newPhoto)
            ->toWebp()
            ->quality(80)
            ->store('photos', 'public');

        if ($oldPathToPhoto) {
            Storage::disk('public')->delete($oldPathToPhoto);
        }

        return $newPath;
    }
}
