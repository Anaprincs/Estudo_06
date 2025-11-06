<?php

namespace Database\Seeders;

use App\Models\Produtos;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('123456')
        ]);

         User::factory()->create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
            'password' => Hash::make('123456')
        ]);

         User::factory()->create([
            'name' => 'Test User 3',
            'email' => 'test3@example.com',
            'password' => Hash::make('123456')
        ]);

          Produtos::create([
            'name' => 'Test User 4',
            'valor' => '10.00', 
            'quantidade' => 45 
        ]);
        Produtos::create([
            'name' => 'Test User 5',
            'valor' => '34.00', 
            'quantidade' => 34  
        ]);
        Produtos::create([
            'name' => 'Test User 6',
            'valor' => '39.00', 
            'quantidade' => 4  
        ]);
    }
    }

