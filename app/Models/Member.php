<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'first_name',
    'last_name',
    'birthdate',
    'report_subject',
    'country',
    'phone',
    'email',
    'company',
    'position',
    'about_me',
    'path_to_photo',
    'is_visible',
])]
class Member extends Model
{
    use HasFactory;

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->path_to_photo
                ? Storage::disk('public')->url($this->path_to_photo)
                : asset('images/default/default-photo.webp'),
        );
    }

    public static function membersCount(): int
    {
        return static::query()->visible()->count();
    }
}
