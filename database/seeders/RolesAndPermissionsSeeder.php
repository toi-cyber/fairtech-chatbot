<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        // Permission::create(['name' => 'Administer roles & permissions']);
        Permission::create(['name' => 'lawyers']);
        Permission::create(['name' => 'users']);
        Permission::create(['name' => 'AIchatbot']);
        Permission::create(['name' => '/digital/home']);

        //create roles
        $role = Role::create(['name' => 'system_admin']);

        $role = Role::create(['name' => 'lawyer'])
        ->givePermissionTo(['lawyers','users','AIchatbot','/digital/home']);

        $role = Role::create(['name' => 'general_user'])
        ->givePermissionTo(['users','AIchatbot','/digital/home']);

        $role = Role::create(['name' => 'admin'])
        ->givePermissionTo(['lawyers', 'users', 'AIchatbot', '/digital/home']);


        $users = User::all();
        foreach ($users as $user) {
            $user->assignRole("lawyer"); 
        }
    }
}
