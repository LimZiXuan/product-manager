@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <div class="page-header">
        <h1>Products</h1>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">+ New product</a>
    </div>

    <form class="filter-bar" method="GET" action="{{ route('admin.products.index') }}">
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                <option value="enabled" @selected(request('status') === 'enabled')>Enabled</option>
                <option value="disabled" @selected(request('status') === 'disabled')>Disabled</option>
            </select>
        </div>

        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Reset</a>
            <a class="btn btn-secondary" href="{{ route('admin.products.export', request()->query()) }}">Export to Excel</a>
        </div>
    </form>

    {{-- Bulk delete form: checkboxes/button below reference this via the form="" attribute,
         so per-row single-delete forms can exist without illegal nested <form> tags. --}}
    <form id="bulk-delete-form" method="POST" action="{{ route('admin.products.bulk-destroy') }}" onsubmit="return confirm('Delete selected products?')">
        @csrf
        @method('DELETE')
    </form>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th><input type="checkbox" onclick="document.querySelectorAll('.product-checkbox').forEach(c => c.checked = this.checked)"></th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><input type="checkbox" class="product-checkbox" name="ids[]" value="{{ $product->id }}" form="bulk-delete-form"></td>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge {{ $product->enabled ? 'badge-enabled' : 'badge-disabled' }}">
                                {{ $product->enabled ? 'Enabled' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <button type="submit" form="bulk-delete-form" class="btn btn-danger">Delete Selected</button>
        {{ $products->links('vendor.pagination.simple') }}
    </div>
@endsection
