<?php

namespace Webkul\Employee\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webkul\Security\Models\User;

class EmployeeCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees_categories')->delete();

        $user = User::first();

        $generateColor = static fn () => sprintf('#%06X', mt_rand(0, 0xFFFFFF));

        $employeesCategories = [
            ['creator_id' => $user?->id, 'name' => 'Sales', 'color' => $generateColor(), 'created_at' => now(), 'updated_at' => now()],
            ['creator_id' => $user?->id, 'name' => 'Trainer', 'color' => $generateColor(), 'created_at' => now(), 'updated_at' => now()],
            ['creator_id' => $user?->id, 'name' => 'Employee', 'color' => $generateColor(), 'created_at' => now(), 'updated_at' => now()],
            ['creator_id' => $user?->id, 'name' => 'Consultant', 'color' => $generateColor(), 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('employees_categories')->insert($employeesCategories);
    }
}
