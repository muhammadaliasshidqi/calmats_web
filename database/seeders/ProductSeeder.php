<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $allSizes = ['S', 'M', 'L', 'XL', 'XXL', 'XXXL'];

        $seedImages = [
            'black' => ['public/images/calmats/collection-01/oversized-tee-front.jpg', 'products/colors/seed-black.jpg'],
            'white' => ['public/images/calmats/collection-01/flatlay-01.jpg', 'products/colors/seed-white.jpg'],
            'navy' => ['public/images/calmats/collection-01/night-ride.jpg', 'products/colors/seed-navy.jpg'],
            'back' => ['public/images/calmats/collection-01/oversized-tee-back.jpg', 'products/gallery/seed-back.jpg'],
            'detail' => ['public/images/calmats/collection-01/atelier-print-detail.jpg', 'products/gallery/seed-detail.jpg'],
        ];

        foreach ($seedImages as [$sourceRel, $dest]) {
            $source = base_path($sourceRel);
            if (File::exists($source) && Storage::disk('public')->missing($dest)) {
                Storage::disk('public')->put($dest, File::get($source));
            }
        }

        $colors = [
            ['name' => 'Hitam', 'hex' => '#191613', 'image' => $seedImages['black'][1]],
            ['name' => 'Putih', 'hex' => '#FFFFFF', 'image' => $seedImages['white'][1]],
            ['name' => 'Navy', 'hex' => '#1F2A44', 'image' => $seedImages['navy'][1]],
        ];

        // [nama, kategori, harga, harga normal, material, unggulan, ukuran yang dijual]
        $items = [
            ['Kaos Basic Oversize', 'Tops', 129000, 159000, 'Cotton Combed 24s', true, $allSizes],
            ['Kemeja Linen Lengan Panjang', 'Tops', 249000, null, 'Linen', true, $allSizes],
            ['Hoodie Fleece Classic', 'Outerwear', 289000, 349000, 'Fleece', true, $allSizes],
            ['Celana Chino Slim', 'Bottoms', 229000, null, 'Twill Stretch', false, ['S', 'M', 'L', 'XL']],
            ['Jaket Coach Water Resistant', 'Outerwear', 319000, null, 'Parachute', false, $allSizes],
            ['Topi Dad Hat', 'Accessories', 89000, null, 'Cotton Twill', false, ['M']],
        ];

        foreach ($items as $i => [$name, $category, $price, $compare, $material, $featured, $sizes]) {
            $variants = [];

            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    $variants[] = ['size' => $size, 'color' => $color['name'], 'stock' => random_int(1, 20)];
                }
            }

            Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'category' => $category,
                    'price' => $price,
                    'compare_at_price' => $compare,
                    'stock_label' => 'Tersedia',
                    'stock_quantity' => collect($variants)->sum('stock'),
                    'sizes' => $sizes,
                    'colors' => $colors,
                    'variant_stock' => $variants,
                    'description' => "{$name} dengan bahan {$material}, nyaman dipakai sehari-hari.",
                    'material' => $material,
                    'image' => $seedImages['black'][1],
                    'gallery' => [$seedImages['back'][1], $seedImages['detail'][1]],
                    'is_featured' => $featured,
                    'is_active' => true,
                    'published_at' => now(),
                    'sort_order' => $i + 1,
                ]
            );
        }
    }
}
