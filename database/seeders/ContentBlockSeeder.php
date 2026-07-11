<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

class ContentBlockSeeder extends Seeder
{
    /**
     * Ensure the well-known content block keys exist, blank/hidden by default,
     * so admins can find and fill them in from the CMS resource.
     */
    public function run(): void
    {
        ContentBlock::query()->firstOrCreate(
            ['key' => 'dashboard-banner'],
            ['title' => null, 'body' => null, 'is_visible' => false],
        );

        ContentBlock::query()->firstOrCreate(
            ['key' => 'request-page-notice'],
            ['title' => null, 'body' => null, 'is_visible' => false],
        );
    }
}
