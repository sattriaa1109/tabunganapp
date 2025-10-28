<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserSeeder extends Seeder
{
    public function run()
    {
        Storage::disk('public')->makeDirectory('profile');
        User::create(['name'=>'Admin','email'=>'admin@example.com','role'=>'admin','password'=>Hash::make('password')]);
        User::factory()->count(8)->create();
        foreach(User::all() as $u){ \App\Models\Saving::create(['user_id'=>$u->id,'balance'=>rand(0,1000)]); }
    }
}
