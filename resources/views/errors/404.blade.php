
@extends('layouts.app')

@section('title', '404 - الصفحة غير موجودة')

@section('content')

<div class="text-center py-5">

    <h1 class="display-1 fw-bold text-danger">404</h1>

    <h2>الصفحة غير موجودة</h2>

    <p class="lead">عذراً، الصفحة التي تبحث عنها غير متوفرة.</p>

    <a href="{{ route('home') }}" class="btn btn-primary">
        العودة للرئيسية
    </a>

</div>

@endsection
