<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->insert([
            [
                'nama_admin' => 'gena',
                'email' => 'gena@gmail.com',
                'password' => Hash::make('123456'),
            ],
        ]);
    }
}
