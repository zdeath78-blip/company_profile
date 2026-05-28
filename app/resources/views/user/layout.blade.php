<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rumah Makan</title>

    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>

<body>

<header class="topbar">
    <div class="logo">🍽 Rumah Makan</div>

    <nav class="menu">
        <a href="/user/dashboard">Home</a>
        <a href="/user/menu">Menu</a>
        <a href="/user/booking">Booking</a>
        <a href="/user/order">Order</a>
        <a href="/user/review">Review</a>
        <a href="/user/checkout" class="btn btn-primary">
    Checkout
</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn-logout">Logout</button>
    </form>
</header>

<main class="container fade-in">
    @yield('content')
</main>

</body>
</html>