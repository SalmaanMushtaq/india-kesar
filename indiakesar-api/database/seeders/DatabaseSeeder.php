<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Admin;
use App\Models\GalleryItem;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Products
        $benefits = [
            'Helps during pregnancy',
            'Helps in fighting cancer and tumor growth',
            'Helps regulating high blood pressure',
            'Helps in treatment of heart diseases',
            'Treats insomnia & depression',
            'Good for skin care',
            'Helps in improving vision'
        ];

        Product::firstOrCreate(
            ['slug' => 'saffron-5-gram'],
            [
                'name' => 'SAFFRON - 5 Gram',
                'weight' => '5 Gram',
                'original_price' => 1750.00,
                'price' => 1000.00,
                'benefits' => $benefits,
                'images' => ['/products/saffron-5g.jpg'],
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'saffron-1-gram'],
            [
                'name' => 'SAFFRON - 1 Gram',
                'weight' => '1 Gram',
                'original_price' => 350.00,
                'price' => 220.00,
                'benefits' => $benefits,
                'images' => ['/products/saffron-1g.jpg'],
            ]
        );

        // 2. Seed Gallery Items
        GalleryItem::firstOrCreate(
            ['title' => 'Blooming Saffron Fields of Pampore'],
            [
                'category' => 'Fields',
                'image' => '/gallery/fields.jpg',
                'description' => 'The historical plateaus of Pampore covered in purple crocus blossoms during the cold late-autumn mornings.'
            ]
        );

        GalleryItem::firstOrCreate(
            ['title' => 'Hand Harvesting at Sunrise'],
            [
                'category' => 'Harvesting',
                'image' => '/gallery/picking.jpg',
                'description' => 'Growers hand-plucking saffron flowers before the sun causes the petals to wilt.'
            ]
        );

        GalleryItem::firstOrCreate(
            ['title' => 'Sorting the Crimson Threads'],
            [
                'category' => 'Processing',
                'image' => '/gallery/sorting.jpg',
                'description' => 'Carefully separating the red Lacha stigmas from the purple petals, an art of extreme precision.'
            ]
        );

        // 3. Seed Admin User
        Admin::firstOrCreate(
            ['email' => 'admin@indiakesar.com'],
            [
                'password_hash' => Hash::make('AdminPassword123!'),
            ]
        );
    }
}
