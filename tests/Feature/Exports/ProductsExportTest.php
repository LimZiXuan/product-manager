<?php

namespace Tests\Feature\Exports;

use App\Exports\ProductsExport;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductsExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_headings_are_correct()
    {
        $export = new ProductsExport();

        $this->assertEquals(
            ['ID', 'Name', 'Category', 'Description', 'Price', 'Stock', 'Status', 'Created At'],
            $export->headings()
        );
    }

    public function test_collection_returns_all_products_without_filters()
    {
        Product::factory()->count(3)->create();

        $export = new ProductsExport();

        $this->assertCount(3, $export->collection());
    }

    public function test_collection_filters_by_enabled_status()
    {
        Product::factory()->count(2)->create(['enabled' => true]);
        Product::factory()->count(1)->create(['enabled' => false]);

        $export = new ProductsExport(status: 'enabled');

        $this->assertCount(2, $export->collection());
    }

    public function test_collection_filters_by_disabled_status()
    {
        Product::factory()->count(2)->create(['enabled' => true]);
        Product::factory()->count(1)->create(['enabled' => false]);

        $export = new ProductsExport(status: 'disabled');

        $this->assertCount(1, $export->collection());
    }

    public function test_collection_filters_by_category()
    {
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        Product::factory()->count(2)->create(['category_id' => $categoryA->id]);
        Product::factory()->count(1)->create(['category_id' => $categoryB->id]);

        $export = new ProductsExport(categoryId: $categoryA->id);

        $this->assertCount(2, $export->collection());
    }

    public function test_map_formats_a_product_row()
    {
        $category = Category::factory()->create(['name' => 'Widgets']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Test Widget',
            'price' => 9.99,
            'stock' => 5,
            'enabled' => true,
        ]);

        $export = new ProductsExport();

        $row = $export->map($product);

        $this->assertSame($product->id, $row[0]);
        $this->assertSame('Test Widget', $row[1]);
        $this->assertSame('Widgets', $row[2]);
        $this->assertSame('Enabled', $row[6]);
    }
}
