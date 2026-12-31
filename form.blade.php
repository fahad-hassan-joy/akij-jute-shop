@extends('admin.layout')

@section('content')
    <form method="post" action="/admin/products{{ $product ? '/'.$product->id : '' }}" enctype="multipart/form-data" class="box p-3">
        @csrf
        <h1 class="h5">{{ $product ? 'Edit product' : 'Add product' }}</h1>
        <label class="d-block mb-2">Name <input name="name" value="{{ old('name', $product?->name) }}" class="form-control" required></label>
        <label class="d-block mb-2">Category
            <select name="category_id" class="form-select" required>
                <option value="">Choose a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="d-block mb-2">Price <input type="number" step="0.01" name="price" value="{{ old('price', $product?->price) }}" class="form-control" required></label>
        <label class="d-block mb-2">Stock <input type="number" name="stock" value="{{ old('stock', $product?->stock) }}" class="form-control" required></label>
        <label class="d-block mb-2">Description (one point per line)
            <textarea name="description" rows="5" class="form-control">{{ old('description', $product?->description) }}</textarea>
        </label>
        <label class="d-block mb-3">Picture <input type="file" name="image" accept="image/*" class="form-control"></label>
        <button class="btn btn-dark">Save product</button>
    </form>
@endsection
