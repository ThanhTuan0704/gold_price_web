<?php

namespace Database\Seeders;

use App\Models\GoldPrice;
use Illuminate\Database\Seeder;

class GoldPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            // Gold
            ['type' => 'gold', 'name' => '610', 'price' => 9500000, 'unit' => 'VND', 'note' => null, 'sort_order' => 1],
            ['type' => 'gold', 'name' => '750', 'price' => 10380000, 'unit' => 'VND', 'note' => null, 'sort_order' => 2],
            ['type' => 'gold', 'name' => '980', 'price' => 15450000, 'unit' => 'VND', 'note' => 'Vàng cu?i', 'sort_order' => 3],
            ['type' => 'gold', 'name' => '99', 'price' => 15630000, 'unit' => 'VND', 'note' => null, 'sort_order' => 4],
            ['type' => 'gold', 'name' => '999', 'price' => 15750000, 'unit' => 'VND', 'note' => null, 'sort_order' => 5],
            ['type' => 'gold', 'name' => '9999', 'price' => 16080000, 'unit' => 'VND', 'note' => null, 'sort_order' => 6],

            // Silver
            ['type' => 'silver', 'name' => '900', 'price' => 90000, 'unit' => 'VND', 'note' => null, 'sort_order' => 1],
            ['type' => 'silver', 'name' => '925 - 999', 'price' => 150000, 'unit' => 'VND', 'note' => null, 'sort_order' => 2],
            ['type' => 'silver', 'name' => 'Phú Quý 1 lu?ng', 'price' => 3165000, 'unit' => 'VND', 'note' => null, 'sort_order' => 3],
            ['type' => 'silver', 'name' => 'Phú Quý 5 lu?ng', 'price' => 3165000, 'unit' => 'VND/lu?ng', 'note' => null, 'sort_order' => 4],
            ['type' => 'silver', 'name' => 'Phú Quý 10 lu?ng', 'price' => 3165000, 'unit' => 'VND/lu?ng', 'note' => null, 'sort_order' => 5],
        ];

        foreach ($rows as $row) {
            GoldPrice::updateOrCreate(
                ['type' => $row['type'], 'name' => $row['name']],
                $row
            );
        }
    }
}

