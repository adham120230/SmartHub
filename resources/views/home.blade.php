
@extends('layouts.app')

@section('title', 'الرئيسية - SmartHub')

@section('content')

<div class="text-center py-5">
    <h1 class="display-4 fw-bold">مرحباً بك في SmartHub</h1>

    <p class="lead mt-3">
        وجهتك الأولى لاكتشاف أحدث الهواتف والإلكترونيات.
    </p>

    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
        تصفح المنتجات
    </a>
</div>

@endsection
