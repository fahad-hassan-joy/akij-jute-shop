@extends('layout')

@section('body')
    @php
        $reg = $register ?? false;
    @endphp

    <div class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 185px)">
    <form method="post" action="{{ $reg ? '/register' : '/login' }}" class="box p-4 w-100" style="max-width: 380px">
        @csrf
