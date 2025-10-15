<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'Line Management',
            'Style Management',
            'DailyWork Management',
            'WorkingLine Management',
            'Efficiency Management',
            'Employee Management',
            'Permission Management',
            'Packing Management',
            'Cutting Management',
            'Report Management',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
