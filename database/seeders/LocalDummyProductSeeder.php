<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\InventoryLocationType;
use App\Enums\MediaType;
use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Enums\QCStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocalDummyProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller = Seller::first();
        if (! $seller) {
            $this->command?->warn('No seller found in database. Skipping dummy product seeding.');

            return;
        }

        $store = Store::where('seller_id', $seller->id)->first() ?? Store::first();
        $location = InventoryLocation::where('seller_id', $seller->id)->first()
            ?? InventoryLocation::first()
            ?? InventoryLocation::create([
                'seller_id' => $seller->id,
                'store_id' => $store?->id,
                'name' => 'Main Warehouse',
                'type' => InventoryLocationType::WAREHOUSE,
                'city' => 'Ludhiana',
                'state' => 'Punjab',
                'pincode' => '141010',
                'is_active' => true,
            ]);

        $brand = Brand::first() ?? Brand::create([
            'name' => 'ALLZONE Originals',
            'slug' => 'allzone-originals',
            'is_verified' => true,
        ]);

        $categories = Category::whereNull('parent_id')->where('is_active', true)->get();
        if ($categories->isEmpty()) {
            $this->command?->warn('No active categories found.');

            return;
        }

        $items = [
            ['title' => 'Samsung Galaxy S24 5G Smartphone (256GB)', 'cat' => 'electronics-technology', 'price' => 64999, 'mrp' => 79999, 'img' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&q=80'],
            ['title' => 'Apple MacBook Air M2 Laptop (13.6-inch)', 'cat' => 'electronics-technology', 'price' => 89990, 'mrp' => 114900, 'img' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&q=80'],
            ['title' => 'Sony WH-1000XM5 Wireless ANC Headphones', 'cat' => 'electronics-technology', 'price' => 24990, 'mrp' => 34990, 'img' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&q=80'],
            ['title' => 'LG 260L Frost-Free Double Door Refrigerator', 'cat' => 'home-kitchen', 'price' => 23490, 'mrp' => 31990, 'img' => 'https://images.unsplash.com/photo-1584568694244-14fbdf83bd30?w=600&q=80'],
            ['title' => 'Philips Air Fryer HD9252 Digital Touch', 'cat' => 'home-kitchen', 'price' => 7999, 'mrp' => 11995, 'img' => 'https://images.unsplash.com/photo-1585515320310-259814833e62?w=600&q=80'],
            ['title' => 'Classic Cotton Casual Oversized Shirt', 'cat' => 'fashion-clothing', 'price' => 999, 'mrp' => 1999, 'img' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80'],
            ['title' => 'Urban Denim Slim Fit Jacket', 'cat' => 'fashion-clothing', 'price' => 1899, 'mrp' => 3499, 'img' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80'],
            ['title' => 'AeroRun Pro Lightweight Running Shoes', 'cat' => 'footwear-accessories', 'price' => 2499, 'mrp' => 4499, 'img' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80'],
            ['title' => 'ChronoX Stainless Steel Analog Watch', 'cat' => 'jewellery-watches', 'price' => 3299, 'mrp' => 5999, 'img' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&q=80'],
            ['title' => 'GlowHerb Vitamin C Brightening Face Serum', 'cat' => 'beauty-health-personal-care', 'price' => 499, 'mrp' => 899, 'img' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=600&q=80'],
            ['title' => 'ProGrip Adjustable Dumbbell Set (20kg)', 'cat' => 'sports-fitness', 'price' => 2999, 'mrp' => 4999, 'img' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=600&q=80'],
            ['title' => 'SmartKids Wooden Learning Blocks Kit', 'cat' => 'toys-baby-kids', 'price' => 799, 'mrp' => 1499, 'img' => 'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?w=600&q=80'],
        ];

        $created = 0;
        foreach ($items as $idx => $item) {
            $category = $categories->firstWhere('slug', $item['cat']) ?? $categories[$idx % $categories->count()];
            $slug = Str::slug($item['title']);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'seller_id' => $seller->id,
                    'category_id' => $category->id,
                    'brand_id' => $brand->id,
                    'title' => $item['title'],
                    'short_desc' => $item['title'] . ' — Genuine product with ALLZONE warranty.',
                    'description' => $item['title'] . ' — Genuine product with ALLZONE verified warranty and fast delivery.',
                    'product_type' => ProductType::SIMPLE,
                    'status' => ProductStatus::ACTIVE,
                    'is_returnable' => true,
                    'is_cod_allowed' => true,
                    'is_quick_capable' => true,
                ]
            );

            $sku = 'AZ-DEMO-' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);
            $variant = ProductVariant::firstOrCreate(
                ['sku' => $sku],
                [
                    'product_id' => $product->id,
                    'name' => 'Standard',
                    'selling_price' => $item['price'],
                    'mrp' => $item['mrp'],
                    'is_default' => true,
                    'is_active' => true,
                ]
            );

            Inventory::firstOrCreate(
                [
                    'variant_id' => $variant->id,
                    'location_id' => $location->id,
                ],
                [
                    'quantity_on_hand' => 25,
                    'quantity_reserved' => 0,
                    'low_stock_threshold' => 5,
                    'is_quick_available' => true,
                ]
            );

            ProductMedia::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'sort_order' => 0,
                ],
                [
                    'variant_id' => $variant->id,
                    'type' => MediaType::IMAGE,
                    'path' => $item['img'],
                ]
            );

            $created++;
        }

        $this->command?->info("LocalDummyProductSeeder complete: {$created} dummy products ready.");
    }
}
