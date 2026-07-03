@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
    <div class="page-header">
        <h1>Edit Product</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.products.update', $product) }}">
            @csrf
            @method('PUT')
            @include('admin.products._form', ['product' => $product])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
