<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class Userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'riofh99.stu@pnc.ac.id',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
            User::create([
                'name' => 'Dosen',
                'email' => 'riohasibuan99@gmail.com',
                'password' => bcrypt('dosen123'),
                'role' => 'dosen',
                'status' => 'active',
            ]);
                User::create([
                    'name' => 'Rio',
                    'email' => 'rfhsbg99@gmail.com',
                    'password' => bcrypt('rio123'),
                    'role' => 'mahasiswa',
                    'status' => 'active',
                ]);
            User::create([
                    'name' => 'Putra',
                    'email' => '240102070@stu.pnc.ac.id',
                    'password' => bcrypt('putra123123'),
                    'role' => 'mahasiswa',
                    'status' => 'active',
                ]);
    }
}
