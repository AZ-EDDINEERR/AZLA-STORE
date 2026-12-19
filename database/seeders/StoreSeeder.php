<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@azla-store.com'],
            ['name' => 'Administrateur', 'password' => Hash::make('azla2026')]
        );

        StoreSetting::updateOrCreate(['id' => 1], [
            'store_name' => 'AZLA-STORE',
            'phone' => '+212 600 000 000',
            'whatsapp' => '212600000000',
            'email' => 'contact@azla-store.com',
            'address' => 'Centre-ville, Maroc',
            'about' => 'AZLA-STORE propose une mode masculine moderne, soignée et accessible.',
            'hero_title' => 'Votre style, votre signature.',
            'hero_subtitle' => 'Découvrez les dernières tendances pour homme et jeune.',
            'hero_image' => null,
            'hero_images' => [
                'settings/azla-background-1.png',
                'settings/azla-background-2.png',
                'settings/azla-background-3.png',
                'settings/azla-background-4.png',
                'settings/azla-background-5.png',
            ],
            'opening_hours' => 'Lun - Sam : 09h00 - 20h00',
            'instagram' => 'https://instagram.com/',
            'facebook' => 'https://facebook.com/',
        ]);

        $products = [
            ['name' => 'Chemise Oxford', 'category' => 'Chemises', 'price' => 249, 'old_price' => 320, 'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf', 'badge' => 'PROMO', 'is_featured' => true, 'is_new' => true],
            ['name' => 'Jean slim noir', 'category' => 'Jeans', 'price' => 299, 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d', 'badge' => 'NOUVEAU', 'is_featured' => true, 'is_new' => true],
            ['name' => 'T-shirt Essential', 'category' => 'T-shirts', 'price' => 149, 'old_price' => 189, 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab', 'badge' => '-20%', 'is_featured' => true],
            ['name' => 'Veste bomber', 'category' => 'Vestes', 'price' => 499, 'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5', 'badge' => 'TENDANCE', 'is_featured' => true, 'is_new' => true],
            ['name' => 'Pantalon chino', 'category' => 'Pantalons', 'price' => 279, 'image' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8', 'is_featured' => true],
            ['name' => 'Casquette urban', 'category' => 'Accessoires', 'price' => 99, 'old_price' => 129, 'image' => 'https://images.unsplash.com/photo-1521369909029-2afed882baee', 'badge' => 'PROMO'],
            ['name' => 'Pull col rond', 'category' => 'Vestes', 'price' => 349, 'image' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633', 'is_featured' => true, 'is_new' => true],
            ['name' => 'Sneakers blanc', 'category' => 'Accessoires', 'price' => 399, 'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772', 'badge' => 'NOUVEAU', 'is_new' => true],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], array_merge([
                'description' => 'Pièce sélectionnée pour allier confort, qualité et style au quotidien.',
                'sizes' => 'S,M,L,XL',
                'in_stock' => true,
            ], $product));
        }
    }
}
