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
        // توليد مستخدمين اثنين لاختبار العزل لاحقاً
        \App\Models\User::factory()->create([
            'name' => 'User One',
            'activity_name' => 'Activity A',
            'email' => 'user1@example.com',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'User Two',
            'activity_name' => 'Activity B',
            'email' => 'user2@example.com',
        ]);
    }
}
