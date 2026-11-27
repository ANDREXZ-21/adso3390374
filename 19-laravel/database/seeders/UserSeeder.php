<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use \App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    $user = new User;
    $user->document = 75123120;
    $user->fullname = 'rey farru';
    $user->gender   = 'male';
    $user->birthdate= '2000-10-15';
    $user->phone    = '3008596548';
    $user->email    = 'reyfarru@gmail.com';
    $user->password = bcrypt('admin');
    $user->role     = 'administrator';
    $user->save();


    # Array
    DB::table('users')->insert([
    'document' => 1086954321,
    'fullname' => 'emanuel',
    'gender'   => 'male',
    'birthdate'=> '2000-11-15',
    'phone'    => '3078659698',
    'email'    => 'emanuel@gmail.com',
    'password' => bcrypt('12345')


    ]);
    }
}
