<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkDestroyProductsRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function __construct(private ProductService $products) {}

    public function index(Request $request)
    {
        $products = $this->products->paginate($request);
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $this->products->create($request->validated());

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->products->update($product, $request->validated());

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $this->products->delete($product);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product deleted.');
    }

    public function bulkDestroy(BulkDestroyProductsRequest $request)
    {
        $count = $this->products->bulkDelete($request->validated('ids'));

        return redirect()
            ->route('admin.products.index')
            ->with('status', "{$count} product(s) deleted.");
    }

    public function export(Request $request)
    {
        $status = $request->status;
        $categoryId = $request->category_id;
        return Excel::download(
            new ProductsExport($status ?: null, $categoryId ?: null),
            'products-' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }
}
