@extends('admin.layout')

@section('content')
    <form method="post" action="/admin/categories" class="d-flex gap-2 mb-3">
        @csrf
        <input name="name" class="form-control" placeholder="New category name" required>
        <button class="btn btn-dark text-nowrap">Add category</button>
    </form>
    <table class="table box align-middle">
        <tr><th>Category</th><th>Products</th><th></th></tr>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <form method="post" action="/admin/categories/{{ $category->id }}/delete">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
