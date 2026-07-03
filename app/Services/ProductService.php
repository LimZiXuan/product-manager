<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function paginate(Request $request, int $perPage = 15)
    {
        return Product::query()
            ->with('category')
            ->when(isset($request->category_id), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when(isset($request->status), function ($query) use ($request) {
                $query->where('enabled', $request->status == 'enabled');
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data)
    {
        $product = Product::create($data);

        return $product->load('category');
    }

    public function update(Product $product, array $data)
    {
        $product->update($data);

        return $product->load('category');
    }

    public function delete(Product $product)
    {
        $product->delete();
    }

    public function bulkDelete(array $ids)
    {
        return Product::whereIn('id', $ids)->delete();
    }
}
