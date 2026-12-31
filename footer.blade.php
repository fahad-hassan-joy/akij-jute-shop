{{-- Change your shop contact details here --}}
@php
    $address = 'Akij House, Level-7,
198 Bir Uttam Shawkat Sarak,
Gulshan Link Road, Tejgaon,
Dhaka-1208, Bangladesh';
    $phone = '01777777777';
    $email = 'info.cto@akijjuteshop.com';
@endphp

<style>
    .site-footer { background: var(--brand); color: #cfe0d6; }
    .site-footer h6 { color: #fff; font-weight: 700; margin-bottom: 22px; }
    .site-footer h6::after { content: ""; display: block; width: 40px; height: 3px; margin-top: 10px; background: var(--gold); }
    .site-footer li { margin-bottom: 12px; }
    .site-footer a { color: #cfe0d6; display: inline-block; }
    .site-footer a:hover { color: #fff; transform: translateX(5px); }
    .site-footer .bottom { border-top: 1px solid rgba(255, 255, 255, .15); }
</style>

<footer class="site-footer pt-5">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-md-4">
                <h4 class="fw-bold text-white">Akij Jute Shop</h4>
                <p class="pe-md-4 mt-3">Everyday products made from natural jute, chosen for quality and made to last.</p>
            </div>
            <div class="col-6 col-md-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="/">Home</a></li>
                    <li><a href="/cart">Cart</a></li>
                    <li><a href="/my-orders">My orders</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6>Categories</h6>
                <ul class="list-unstyled">
                    @foreach (\App\Models\Category::orderBy('name')->get() as $category)
                        <li><a href="/?category={{ $category->id }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Contact Info</h6>
                <ul class="list-unstyled">
                    <li>{{ $address }}</li>
                    <li>{{ $phone }}</li>
                    <li>{{ $email }}</li>
                </ul>
            </div>
        </div>
        <div class="bottom py-3">
            <small>&copy; {{ date('Y') }} Akij Jute Shop. All rights reserved.</small>
        </div>
    </div>
</footer>
