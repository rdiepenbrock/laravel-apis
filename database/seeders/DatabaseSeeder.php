<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $defaultUser = User::create([
            'name' => 'R.J. Diepenbrock',
            'email' => 'rjdwebsites@gmail.com',
            'password' => Hash::make('rjdWebs!tes2023'),
            'email_verified_at' => now(),
       ]);

       $users = collect([$defaultUser])
           ->merge(User::factory(9)->create());

       Ticket::factory(100)
           ->recycle($users)
           ->create();

       User::create([
           'email' => 'manager@example.com',
           'password' => Hash::make('password'),
           'name' => 'Manager',
           'is_manager' => true,
       ]);
    }
}
