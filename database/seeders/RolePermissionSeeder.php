<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Permissions
        Permission::create(['name' => 'edit post']);
        Permission::create(['name' => 'delete post']);
        Permission::create(['name' => 'publish post']);

        // Buat Roles
        $adminRole = Role::create(['name' => 'admin']);
        $authorRole = Role::create(['name' => 'author']);

        // Assign permissions ke role
        $adminRole->givePermissionTo(Permission::all());
        $authorRole->givePermissionTo(['edit post']);

        // Assign role ke user contoh
        $adminUser = User::find(1); // Sesuaikan ID
        if ($adminUser) {
            $adminUser->assignRole('admin');
        }

        $authorUser = User::find(2); // Sesuaikan ID
        if ($authorUser) {
            $authorUser->assignRole('author');
        }
    }
}
