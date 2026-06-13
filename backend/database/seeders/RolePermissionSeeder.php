<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $touristRole = Role::create(['name' => 'tourist']);
        $guiderRole = Role::create(['name' => 'guider']);

        // Create permissions
        $adminPermission = Permission::create(['name' => 'create.users']);
        $touristPermission = Permission::create(['name' => 'deleteAccount']);
        $guiderPermission = Permission::create(['name' => 'viewMyTrips']);

        // Assign permissions to roles
        $adminRole->givePermissionTo($adminPermission);
        $touristRole->givePermissionTo($touristPermission);
        $guiderRole->givePermissionTo($guiderPermission);

        // Assign role to user
        $adminUser = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123')
        ]);
        $adminUser->assignRole('admin');

        $touristUser = User::create([
            'name' => 'ttourist',
            'email' => 'ttourist500@gmail.com',
            'password' => Hash::make('tourist123')
        ]);
        $touristUser->assignRole('tourist');

        $guiderUser = User::create([
            'name' => 'tour.guider',
            'email' => 'guider66457@gmail.com',
            'password' => Hash::make('guider123')
        ]);
        $guiderUser->assignRole('guider');
    }
}
