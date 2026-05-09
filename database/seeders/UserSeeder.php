<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\user;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Division;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $superAdminRole = Role::where('name', 'Super Admin')->first();
        $superAdminRole = Role::where('name', 'Super Admin')->firstOrCreate([
            'name' => 'Super Admin',
            'division_id' => Division::where('name', 'IT')->first()->id ?? null // fallback
        ]);
        // $adminRole = Role::where('name', 'Admin')->first();
        // $driverRole = Role::where('name', 'Driver')->first();
        $adminRole = Role::where('name', 'Admin')->firstOrCreate([
            'name' => 'Admin',
            'division_id' => Division::where('name', 'Logistik')->first()->id ?? null // fallback
        ]);
        $driverRole = Role::where('name', 'Driver')->firstOrCreate([
            'name' => 'Driver',
            'division_id' => Division::where('name', 'Logistik')->first()->id ?? null // fallback
        ]);

        // Menambahkan Super Admin untuk IT
        // User::create([
        //     'nip' => '1',
        //     'role_id' => $superAdminRole->id,
        //     'name' => 'Super Admin IT',
        //     'email' => 'superadmin.it@gmail.com',
        //     'password' => Hash::make('password'),
        //     'phone_number' => '081234567890',
        // ]);
        User::updateOrCreate(
            ['email' => 'superadmin.it@gmail.com'], // unik identifier
            [
                'nip' => '1',
                'role_id' => $superAdminRole->id,
                'name' => 'Super Admin IT',
                'email' => 'superadmin.it@gmail.com',
                'password' => Hash::make('password'),
                'phone_number' => '081234567890',
            ]
        );

        // Menambahkan Admin dan Driver untuk Logistik
        User::create([
            'nip' => '2',
            'role_id' => $adminRole->id,
            'name' => 'Admin Logistik',
            'email' => 'admin.logistik@example.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567891',
        ]);

        User::create([
            'nip' => '3',
            'role_id' => $driverRole->id,
            'name' => 'Driver Logistik',
            'email' => 'driver.logistik@example.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567892',
        ]);
    }
}
