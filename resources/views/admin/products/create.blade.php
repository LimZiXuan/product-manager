@extends('layouts.admin')

@section('title', 'New Product')

@section('content')
    <div class="page-header">
        <h1>New Product</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf
            @include('admin.products._form', ['product' => null])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create</button>
                <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
