<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleAdmin = Role::updateOrCreate(['name' => 'admin']);
        $roleStandard = Role::updateOrCreate(['name' => 'standard']);
        $permissionManageDocuments = Permission::updateOrCreate(['name'=> 'manage documents']);
        $roleAdmin->givePermissionTo($permissionManageDocuments);

        $userAdmin1 = User::find(1);
        $userAdmin2 = User::find(2);
        $userStandard1 = User::find(3);
        $userStandard2 = User::find(4);
        $userAdmin1->assignRole($roleAdmin);
        $userAdmin2->assignRole($roleAdmin);
        $userStandard1->assignRole($roleStandard);
        $userStandard2->assignRole($roleStandard);
    }
}
