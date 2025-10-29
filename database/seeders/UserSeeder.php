<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(array(
            array(
                'name' => 'admin nadi',
                'email' => 'xyliexy@gmail.com',
                'phone' => '667665446',
                'nik' => '54654786',
                'gender' => 'female',
                'role' => 'admin',
                'password' => bcrypt('11333356')
            ),
            array(
                'name' => 'User Cio',
                'email' => 'cioci@gmail.com',
                'phone' => '8437578',
                'nik' => '8974357853',
                'gender' => 'male',
                'role' => 'user',
                'password' => bcrypt('11383356')
            ),
        ));
    }
}
