<?php

namespace Tests\Feature\Product;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductBulkDestroyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->create());
    }

    public function test_can_bulk_delete_products()
    {
        $products = Product::factory()->count(3)->create();

        $response = $this->deleteJson('/api/products/bulk-destroy', [
            'ids' => $products->pluck('id')->toArray(),
        ]);

        $response->assertOk()->assertJson(['deleted' => 3]);

        foreach ($products as $product) {
            $this->assertSoftDeleted('products', ['id' => $product->id]);
        }
    }

    public function test_bulk_delete_rejects_nonexistent_ids()
    {
        $response = $this->deleteJson('/api/products/bulk-destroy', [
            'ids' => [999999],
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('ids.0');
    }

    public function test_bulk_delete_rejects_empty_ids_array()
    {
        $response = $this->deleteJson('/api/products/bulk-destroy', [
            'ids' => [],
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('ids');
    }

    public function test_bulk_delete_requires_ids_field()
    {
        $response = $this->deleteJson('/api/products/bulk-destroy', []);

        $response->assertStatus(422)->assertJsonValidationErrors('ids');
    }
}
