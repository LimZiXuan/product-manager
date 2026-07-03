<div class="form-group">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product?->name) }}">
</div>

<div class="form-group">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
        <option value="">-- Select --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $product?->description) }}</textarea>
</div>

<div class="form-group">
    <label for="price">Price</label>
    <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product?->price) }}">
</div>

<div class="form-group">
    <label for="stock">Stock</label>
    <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $product?->stock) }}">
</div>

<div class="form-group form-check">
    <input type="hidden" name="enabled" value="0">
    <input type="checkbox" id="enabled" name="enabled" value="1" @checked(old('enabled', $product?->enabled ?? true))>
    <label for="enabled">Enabled</label>
</div>
