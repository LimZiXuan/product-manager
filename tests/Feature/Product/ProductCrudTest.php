<?php

namespace Tests\Feature\Product;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_list_products()
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(401);
    }

    public function test_can_list_products()
    {
        Sanctum::actingAs(User::factory()->create());

        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_can_filter_products_by_category()
    {
        Sanctum::actingAs(User::factory()->create());

        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        Product::factory()->count(2)->create(['category_id' => $categoryA->id]);
        Product::factory()->count(1)->create(['category_id' => $categoryB->id]);

        $response = $this->getJson('/api/products?category_id=' . $categoryA->id);

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_can_filter_products_by_status()
    {
        Sanctum::actingAs(User::factory()->create());

        Product::factory()->count(2)->create(['enabled' => true]);
        Product::factory()->count(1)->create(['enabled' => false]);

        $response = $this->getJson('/api/products?status=enabled');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_can_create_product_with_valid_data()
    {
        Sanctum::actingAs(User::factory()->create());

        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'category_id' => $category->id,
            'description' => 'A product for testing.',
            'price' => 19.99,
            'stock' => 10,
            'enabled' => true,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Test Product');

        $this->assertDatabaseHas('products', ['name' => 'Test Product']);
    }

    public function test_cannot_create_product_with_invalid_data()
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/products', [
            'name' => '',
            'category_id' => 999999,
            'price' => -5,
            'stock' => -1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'category_id', 'price', 'stock']);
    }

    public function test_can_show_a_single_product()
    {
        Sanctum::actingAs(User::factory()->create());

        $product = Product::factory()->create();

        $response = $this->getJson('/api/products/' . $product->id);

        $response->assertOk()->assertJsonPath('data.id', $product->id);
    }

    public function test_returns_404_for_missing_product()
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->getJson('/api/products/999999');

        $response->assertStatus(404);
    }

    public function test_can_update_a_product()
    {
        Sanctum::actingAs(User::factory()->create());

        $product = Product::factory()->create(['name' => 'Old Name']);

        $response = $this->putJson('/api/products/' . $product->id, [
            'name' => 'New Name',
        ]);

        $response->assertOk()->assertJsonPath('data.name', 'New Name');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'New Name']);
    }

    public function test_cannot_update_a_product_with_invalid_data()
    {
        Sanctum::actingAs(User::factory()->create());

        $product = Product::factory()->create();

        $response = $this->putJson('/api/products/' . $product->id, [
            'price' => -1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('price');
    }

    public function test_can_delete_a_product()
    {
        Sanctum::actingAs(User::factory()->create());

        $product = Product::factory()->create();

        $response = $this->deleteJson('/api/products/' . $product->id);

        $response->assertOk()->assertJson(['message' => 'Product deleted.']);

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }
}
