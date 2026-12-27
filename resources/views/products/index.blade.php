
@extends('layouts.app')

@section('title', 'المنتجات - SmartHub')

@section('content')

<h2 class="text-center mb-4">منتجاتنا</h2>

<div class="row">

    @forelse($products as $product)
@if($loop->first)
    <span class="badge bg-success">أول منتج</span>
@endif

@if($loop->last)
    <span class="badge bg-danger">آخر منتج</span>
@endif
        <div class="col-md-4 mb-4">

            <div class="card p-3 h-100">

                <h5>{{ $product['name'] }}</h5>
<p>رقم المنتج: {{ $loop->iteration }}</p>
                <p>السعر: ${{ $product['price'] }}</p>

                <p>التصنيف: {{ $product['category'] }}</p>

                <p>{{ $product['description'] }}</p>

                @if($product['price'] < 50)
                    <span class="badge bg-success">عرض خاص</span>
                @endif

                <a href="{{ route('products.show', $product['id']) }}"
                   class="btn btn-primary mt-3">
                    التفاصيل
                </a>

            </div>

        </div>

    @empty

        <p class="text-center">لا يوجد منتجات حالياً</p>

    @endforelse

</div>

@endsection
