
@extends('layouts.app')

@section('title', 'تفاصيل المنتج - SmartHub')

@section('content')

<div class="card p-4 mx-auto" style="max-width: 600px;">

    <h2 class="text-center mb-4">{{ $product['name'] }}</h2>

    <p><strong>رقم المنتج:</strong> {{ $product['id'] }}</p>

    <p><strong>السعر:</strong> ${{ $product['price'] }}</p>

    <p><strong>التصنيف:</strong> {{ $product['category'] }}</p>

    <p><strong>الوصف:</strong> {{ $product['description'] }}</p>

    <a href="{{ route('products.index') }}" class="btn btn-secondary">
        رجوع إلى المنتجات
    </a>

</div>

@endsection
