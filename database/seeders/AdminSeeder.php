<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            Admin::ID => Str::uuid(),
            Admin::NAME => 'Супер Администратор',
            Admin::EMAIL => 'super@oae-admin.com',
            Admin::PASSWORD => bcrypt('super123'),
            Admin::ROLE => 'super_admin',
        ]);

        Admin::create([
            Admin::ID => Str::uuid(),
            Admin::NAME => 'Администратор',
            Admin::EMAIL => 'admin@oae-admin.com',
            Admin::PASSWORD => bcrypt('admin123'),
            Admin::ROLE => 'admin',
        ]);
    }
}
