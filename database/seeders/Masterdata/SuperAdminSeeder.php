<?php

namespace Database\Seeders\Masterdata;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles & permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Ambil semua permission
        $permissions = Permission::all();

        // 2. Buat role superadmin
        $role = Role::firstOrCreate(
            ['name' => 'superadmin'],
            ['guard_name' => 'web']
        );

        // 3. Assign semua permission ke role
        $role->syncPermissions($permissions);

        // 4. Buat user superadmin
        $name       = 'superadmin';
        $email      = isAppsName() ? 'superadmin@gmail.com' : 'superadmin@gmail.com';
        $pass       = isAppsName() ? Hash::make('administrator') : Hash::make('administrator');
        $companyid  = isAppsName() ? 1 : 2;
        $accType    = 1;
        $accRole    = 'superadmin';
        $user   = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $pass,
                'company_id' => $companyid,
                'account_type' => $accType,
                'account_role' => $accRole,
                'status' => 1

            ]
        );

        // 5. Assign role ke user
        $user->assignRole($role);
    }
}
