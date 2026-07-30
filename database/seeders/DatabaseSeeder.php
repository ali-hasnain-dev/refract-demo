<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        User::firstOrCreate([
            'email' => 'admin@test.com',
        ],[
            'name' => 'Admin User',
            'password' => 'password'
        ]);

        User::factory(10000)->create();

        $this->call(BlogSeeder::class);
        $this->call(NotificationSeeder::class);
    }
}
