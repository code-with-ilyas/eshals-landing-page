<?php

namespace App\Support;

/**
 * Static shop catalogue for the landing pages.
 *
 * Products are shown from the images already stored in
 * public/assets/images. No prices are listed on the site; customers
 * ask for price and availability on WhatsApp.
 */
class Catalog
{
    public static function categories(): array
    {
        return [
            [
                'slug' => 'women',
                'name' => "Women's Wear",
                'description' => 'Elegant embroidered suits and outfits in premium quality fabrics.',
                'image' => 'assets/images/24.jpg',
                'route' => 'clothes.index',
                'anchor' => 'women',
            ],
            [
                'slug' => 'men',
                'name' => "Men's Wear",
                'description' => 'Modern and classy menswear for casual and formal occasions.',
                'image' => 'assets/images/18.jpg',
                'route' => 'clothes.index',
                'anchor' => 'men',
            ],
            [
                'slug' => 'girls',
                'name' => 'Girls Dresses',
                'description' => 'Beautiful and stylish dresses for little girls, perfect for parties and daily wear.',
                'image' => 'assets/images/21.jpg',
                'route' => 'clothes.index',
                'anchor' => 'girls',
            ],
            [
                'slug' => 'purses',
                'name' => 'Purses & Bags',
                'description' => 'Trendy, high-quality purses and bags to complement any outfit.',
                'image' => 'assets/images/26.jpg',
                'route' => 'purses.index',
                'anchor' => null,
            ],
            [
                'slug' => 'bed-sets',
                'name' => 'Bed Sets',
                'description' => 'Soft, colourful razayi and bed sets that make every bedroom feel new.',
                'image' => 'assets/images/10.jpg',
                'route' => 'bedsets.index',
                'anchor' => null,
            ],
        ];
    }

    public static function products(string $category): array
    {
        $products = [
            'women' => [
                ['name' => 'Maroon Mirror-Work Embroidered Suit', 'image' => 'assets/images/2.jpg', 'tag' => 'Unstitched'],
                ['name' => 'Plum Pink Embroidered Suit', 'image' => 'assets/images/3.jpg', 'tag' => 'Unstitched'],
                ['name' => 'Sky Blue Floral Embroidered Suit', 'image' => 'assets/images/4.jpg', 'tag' => 'Unstitched'],
                ['name' => 'Rose Pink Floral Embroidered Suit', 'image' => 'assets/images/5.jpg', 'tag' => 'Unstitched'],
                ['name' => 'Purple Traditional Embroidered Suit', 'image' => 'assets/images/8.jpg', 'tag' => 'Unstitched'],
                ['name' => 'Bottle Green Embroidered Suit', 'image' => 'assets/images/9.jpg', 'tag' => 'Unstitched'],
                ['name' => 'Aqua Fancy Embroidered Suit — KSS-034', 'image' => 'assets/images/24.jpg', 'tag' => 'Fancy'],
                ['name' => 'Classic 3-Piece Women Outfit', 'image' => 'assets/images/1.jpg', 'tag' => '3-Piece'],
                ['name' => 'Elegant Women Outfit', 'image' => 'assets/images/7.jpg', 'tag' => 'New'],
            ],
            'men' => [
                ['name' => 'Classic Men Outfit', 'image' => 'assets/images/18.jpg', 'tag' => 'Casual'],
                ['name' => 'Formal Men Outfit', 'image' => 'assets/images/19.jpg', 'tag' => 'Formal'],
            ],
            'girls' => [
                ['name' => 'Black Party Dress with White Shirt', 'image' => 'assets/images/21.jpg', 'tag' => 'Party'],
                ['name' => 'Girls Festive Dress', 'image' => 'assets/images/20.jpg', 'tag' => 'Festive'],
                ['name' => 'Girls Daily Wear Dress', 'image' => 'assets/images/22.jpg', 'tag' => 'Daily Wear'],
                ['name' => 'Kids Comfort Dress', 'image' => 'assets/images/6.jpg', 'tag' => 'Kids'],
            ],
            'purses' => [
                ['name' => 'Checkered Crossbody Bag — Black', 'image' => 'assets/images/26.jpg', 'tag' => 'Crossbody'],
                ['name' => 'Monogram Crossbody Bag — Black', 'image' => 'assets/images/27.jpg', 'tag' => 'Crossbody'],
                ['name' => 'Crossbody Bag Collection', 'image' => 'assets/images/28.jpg', 'tag' => 'Collection'],
                ['name' => 'Ladies Handbag', 'image' => 'assets/images/25.jpg', 'tag' => 'Handbag'],
            ],
            'bed-sets' => [
                ['name' => '6Pc Vicky Razayi Set — Navy Floral', 'image' => 'assets/images/10.jpg', 'tag' => '6 Piece'],
                ['name' => '6Pc Vicky Razayi Set — Gold Classic', 'image' => 'assets/images/11.jpg', 'tag' => '6 Piece'],
                ['name' => '6Pc Vicky Razayi Set — Pink Roses', 'image' => 'assets/images/12.jpg', 'tag' => '6 Piece'],
                ['name' => '6Pc Vicky Razayi Set — Red Geometric', 'image' => 'assets/images/13.jpg', 'tag' => '6 Piece'],
                ['name' => '6Pc Vicky Razayi Set — Maroon Leaves', 'image' => 'assets/images/14.jpg', 'tag' => '6 Piece'],
                ['name' => '6Pc Vicky Razayi Set — Black Royal', 'image' => 'assets/images/15.jpg', 'tag' => '6 Piece'],
                ['name' => '6Pc Vicky Razayi Set — Colourful Blocks', 'image' => 'assets/images/16.jpg', 'tag' => '6 Piece'],
            ],
        ];

        return $products[$category] ?? [];
    }

    public static function featured(): array
    {
        return [
            ['name' => 'Aqua Fancy Embroidered Suit — KSS-034', 'image' => 'assets/images/24.jpg', 'category' => "Women's Wear", 'route' => 'clothes.index', 'anchor' => 'women'],
            ['name' => '6Pc Vicky Razayi Set — Navy Floral', 'image' => 'assets/images/10.jpg', 'category' => 'Bed Sets', 'route' => 'bedsets.index', 'anchor' => null],
            ['name' => 'Black Party Dress with White Shirt', 'image' => 'assets/images/21.jpg', 'category' => 'Girls Dresses', 'route' => 'clothes.index', 'anchor' => 'girls'],
            ['name' => 'Checkered Crossbody Bag — Black', 'image' => 'assets/images/26.jpg', 'category' => 'Purses & Bags', 'route' => 'purses.index', 'anchor' => null],
            ['name' => 'Maroon Mirror-Work Embroidered Suit', 'image' => 'assets/images/2.jpg', 'category' => "Women's Wear", 'route' => 'clothes.index', 'anchor' => 'women'],
            ['name' => '6Pc Vicky Razayi Set — Pink Roses', 'image' => 'assets/images/12.jpg', 'category' => 'Bed Sets', 'route' => 'bedsets.index', 'anchor' => null],
            ['name' => 'Rose Pink Floral Embroidered Suit', 'image' => 'assets/images/5.jpg', 'category' => "Women's Wear", 'route' => 'clothes.index', 'anchor' => 'women'],
            ['name' => 'Monogram Crossbody Bag — Black', 'image' => 'assets/images/27.jpg', 'category' => 'Purses & Bags', 'route' => 'purses.index', 'anchor' => null],
        ];
    }
}
