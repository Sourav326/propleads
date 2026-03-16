<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // RoleSeeder::class,
            // CompanySeeder::class,
            // MessageSeeder::class,
            // PropertySeeder::class,
            // MessageTemplateSeeder::class,
            // CampaignSegmentSeeder::class,
            CampaignSeeder::class,
            CampaignStatsSeeder::class,
        ]);
    }
}