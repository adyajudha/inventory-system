<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\UnitOfMeasure;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Seed demo master data and items (including some low-stock) for local testing.
     */
    public function run(): void
    {
        $categories = Category::factory(4)->create();
        $units = UnitOfMeasure::factory(3)->create();

        Item::factory(20)
            ->recycle($categories)
            ->recycle($units)
            ->create();

        Item::factory(5)
            ->lowStock()
            ->recycle($categories)
            ->recycle($units)
            ->create();
    }
}
