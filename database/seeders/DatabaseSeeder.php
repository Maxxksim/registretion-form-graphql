<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Member::factory(20)->create();
        User::query()->updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin')],
        );
    }
}
