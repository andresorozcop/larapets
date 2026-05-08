<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // updateOrCreate: en BD vacía inserta; si ya existen (re-seed), actualiza photo y demás campos.
        User::updateOrCreate(
            ['email' => 'Johnw@mail.com'],
            [
                'document' => 75000001,
                'fullname' => 'John Wick',
                'gender' => 'Male',
                'birthdate' => '1961-07-02',
                'phone' => 3100000001,
                'password' => 'admin',
                'role' => 'Admin',
                'photo' => 'johnw.png',
            ]
        );

        User::updateOrCreate(
            ['email' => 'larac@mail.com'],
            [
                'document' => 75000002,
                'fullname' => 'Lara Croft',
                'gender' => 'Female',
                'birthdate' => '1968-02-14',
                'phone' => 3100000002,
                'password' => '123456',
                'photo' => 'larac.png',
            ]
        );
    }
}
