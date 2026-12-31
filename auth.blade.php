@extends('layout')

@section('body')
    @php
        $reg = $register ?? false;
    @endphp

    <div class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 185px)">
    <form method="post" action="{{ $reg ? '/register' : '/login' }}" class="box p-4 w-100" style="max-width: 380px">
        @csrf
<h1 class="h4">{{ $reg ? 'Create account' : 'Log in' }}</h1>

        @if ($reg)
            <input name="name" class="form-control mb-2" placeholder="Name" required>
        @endif
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button class="btn btn-dark w-100">{{ $reg ? 'Create account' : 'Log in' }}</button>

        <p class="mt-3 mb-0 text-center">
<a href="{{ $reg ? '/login' : '/register' }}">{{ $reg ? 'Log in' : 'Create account' }}</a>
        </p>
    </form>
    </div>
@endsection
