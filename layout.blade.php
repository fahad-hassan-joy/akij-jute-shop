@extends('layout')

@section('body')
    <div class="row g-4">
        <aside class="col-md-3 col-lg-2">
            <div class="box side p-2">
                @foreach ([
                    ['admin', 'Dashboard'],
                    ['admin/products', 'Products'],
                    ['admin/categories', 'Categories'],
                    ['admin/pos', 'Counter sale'],
                    ['admin/orders', 'Orders'],
                ] as [$url, $label])
                    <a href="/{{ $url }}" class="{{ request()->is($url) ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </aside>
        <section class="col-md-9 col-lg-10">
            @yield('content')
        </section>
    </div>
@endsection
