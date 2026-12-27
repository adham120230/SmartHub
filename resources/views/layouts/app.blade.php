
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartHub')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">SmartHub</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('home') }}">الرئيسية</a>
            <a class="nav-link" href="{{ route('about') }}">من نحن</a>
            <a class="nav-link" href="{{ route('contact') }}">تواصل معنا</a>
            <a class="nav-link" href="{{ route('offers') }}">العروض</a>
            <a class="nav-link" href="{{ route('products.index') }}">المنتجات</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<footer class="bg-dark text-white text-center p-3 mt-5">
    جميع الحقوق محفوظة © {{ date('Y') }} SmartHub
</footer>

</body>
</html>
