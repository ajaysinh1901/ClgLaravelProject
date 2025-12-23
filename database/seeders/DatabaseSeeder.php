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
        // Call all seeders in order
        $this->call([
            AdminSeeder::class,
            ProductSeeder::class,
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->info('📧 Admin Login Credentials:');
        $this->command->info('   Email: admin@hanumant.com');
        $this->command->info('   Password: admin123');
        $this->command->info('');
        $this->command->info('📧 Test User Credentials:');
        $this->command->info('   Email: test@example.com');
        $this->command->info('   Password: password');
    }
}
