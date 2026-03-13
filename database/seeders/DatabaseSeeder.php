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
        User::create([
            'name' => 'Cristina',
            'email' => 'a@a.com',
            'password' => bcrypt('12345678'),
        ]);
        // User::factory(10)->create();

        $this->call([
            ProjectSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,

        ]);
    }
}
