@extends('admin.layout')

@section('content')
    <a href="/admin/products/create" class="btn btn-dark mb-3">Add product</a>
    <table class="table box align-middle">
        <tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
        @foreach ($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category?->name ?? 'None' }}</td>
                <td>৳{{ $p->price }}</td>
                <td>
                    <span class="badge {{ $p->stock <= 0 ? 'text-bg-danger' : ($p->stock <= 5 ? 'text-bg-warning' : 'text-bg-success') }}">{{ $p->stock }}</span>
                </td>
                <td><a href="/admin/products/{{ $p->id }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
            </tr>
        @endforeach
    </table>
@endsection
