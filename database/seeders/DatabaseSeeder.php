<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            DemoDataSeeder::class,
            InquirySeeder::class,
        ]);

        // Ensure every seeded company has a logo and every seeded project has
        // sample portfolio photos. Both commands are idempotent.
        if ($this->command) {
            Artisan::call('promart:logos');
            Artisan::call('promart:project-photos');
        }
    }
}
