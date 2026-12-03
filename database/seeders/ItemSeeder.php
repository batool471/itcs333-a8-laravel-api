<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 20],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 50],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 35],
            ['name' => 'Ruler', 'price' => 2.00, 'stock' => 15],
            ['name' => 'Highlighter', 'price' => 1.75, 'stock' => 30],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}