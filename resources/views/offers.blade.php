
@extends('layouts.app')

@section('title', 'العروض - SmartHub')

@section('content')

<div class="text-center py-5">
    <h1 class="fw-bold">عروض SmartHub</h1>

    <p class="lead">
        اكتشف أحدث العروض والخصومات على منتجاتنا.
    </p>

    <a href="{{ route('products.index') }}" class="btn btn-primary">
        اكتشف المنتجات
    </a>
</div>

@endsection
