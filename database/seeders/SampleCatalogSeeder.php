<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample categories and products for local development.
 *
 * Safe to run again: records that already exist, edited or deleted, are left alone.
 */
class SampleCatalogSeeder extends Seeder
{
    /**
     * Parent category => subcategory => products.
     *
     * @var array<string, array<string, array<int, array<string, mixed>>>>
     */
    private const CATALOG = [
        'Pantry' => [
            'Honey & Sweeteners' => [
                ['name' => 'Raw Organic Honey', 'sku' => 'HON-RAW-500', 'price' => '15.99', 'sale_price' => '12.99', 'quantity' => 48, 'size_value' => '500', 'size_unit' => 'gm', 'featured' => true],
                ['name' => 'Wild Forest Honey', 'sku' => 'HON-FOR-250', 'price' => '9.99', 'quantity' => 30, 'size_value' => '250', 'size_unit' => 'gm'],
                ['name' => 'Coconut Sugar', 'sku' => 'SWT-COC-1K', 'price' => '7.50', 'quantity' => 60, 'size_value' => '1', 'size_unit' => 'kg'],
            ],
            'Oils & Vinegars' => [
                ['name' => 'Extra Virgin Olive Oil', 'sku' => 'OIL-OLV-750', 'price' => '24.99', 'sale_price' => '19.99', 'quantity' => 36, 'size_value' => '750', 'size_unit' => 'ml', 'featured' => true],
                ['name' => 'Cold-Pressed Coconut Oil', 'sku' => 'OIL-COC-500', 'price' => '13.50', 'quantity' => 25, 'size_value' => '500', 'size_unit' => 'ml'],
                ['name' => 'Apple Cider Vinegar', 'sku' => 'VIN-ACV-1L', 'price' => '8.25', 'quantity' => 0, 'size_value' => '1', 'size_unit' => 'l'],
            ],
            'Grains & Nuts' => [
                ['name' => 'Organic Quinoa', 'sku' => 'GRN-QUI-1K', 'price' => '6.99', 'quantity' => 80, 'size_value' => '1', 'size_unit' => 'kg'],
                ['name' => 'Raw Organic Almonds', 'sku' => 'NUT-ALM-500', 'price' => '8.99', 'quantity' => 72, 'size_value' => '500', 'size_unit' => 'gm', 'featured' => true],
                ['name' => 'Brown Basmati Rice', 'sku' => 'GRN-RIC-2K', 'price' => '11.00', 'quantity' => 40, 'size_value' => '2', 'size_unit' => 'kg'],
            ],
        ],
        'Beverages' => [
            'Tea' => [
                ['name' => 'Organic Green Tea', 'sku' => 'TEA-GRN-100', 'price' => '9.99', 'quantity' => 55, 'size_value' => '100', 'size_unit' => 'gm'],
                ['name' => 'Chamomile Tea Bags', 'sku' => 'TEA-CHM-25', 'price' => '5.75', 'sale_price' => '4.50', 'quantity' => 0, 'size_value' => '25', 'size_unit' => 'pcs'],
            ],
            'Coffee' => [
                ['name' => 'Single-Origin Coffee Beans', 'sku' => 'COF-SNG-250', 'price' => '14.00', 'quantity' => 20, 'size_value' => '250', 'size_unit' => 'gm'],
            ],
        ],
        'Personal Care' => [
            'Skincare' => [
                ['name' => 'Organic Skincare Set', 'sku' => 'SKN-SET-01', 'price' => '39.99', 'quantity' => 12, 'featured' => true],
                ['name' => 'Aloe Vera Gel', 'sku' => 'SKN-ALO-200', 'price' => '7.25', 'quantity' => 34, 'size_value' => '200', 'size_unit' => 'ml'],
                ['name' => 'Lavender Hand Cream', 'sku' => 'SKN-LAV-75', 'price' => '6.50', 'quantity' => 18, 'size_value' => '75', 'size_unit' => 'ml', 'is_active' => false],
            ],
        ],
    ];

    public function run(): void
    {
        $sortOrder = 0;

        foreach (self::CATALOG as $parentName => $subcategories) {
            $parent = $this->category($parentName, ++$sortOrder, ['featured' => true]);

            foreach ($subcategories as $name => $products) {
                $category = $this->category($name, ++$sortOrder, ['parent_id' => $parent->id]);

                foreach ($products as $product) {
                    Product::withTrashed()->firstOrCreate(
                        ['sku' => $product['sku']],
                        [...$product, 'category_id' => $category->id],
                    );
                }
            }
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function category(string $name, int $sortOrder, array $attributes): Category
    {
        return Category::query()->firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name, 'sort_order' => $sortOrder, ...$attributes],
        );
    }
}
