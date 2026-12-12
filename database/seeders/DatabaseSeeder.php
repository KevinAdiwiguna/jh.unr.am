<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProfileSeeder::class,
            DegreeSeeder::class,
            AppointmentSeeder::class,
            ResearchAreaSeeder::class,
            PublicationSeeder::class,
            ProjectSeeder::class,
            ActivitySeeder::class,
            AwardSeeder::class,
            BookSeeder::class,
            SupervisionSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
