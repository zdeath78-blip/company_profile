<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h4>🍽 Admin Panel</h4>
    <hr>

    <a href="/admin/dashboard">Dashboard</a>
    <a href="/admin/menu">Menu</a>
    <a href="/admin/category">Kategori</a>
    <a href="/admin/booking">Booking</a>
    <a href="/admin/order">Order</a>
    <a href="/admin/review">Review</a>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn-logout">Logout</button>
    </form>

</div>

<!-- CONTENT -->
<div class="content">

    @yield('content')

</div>

</body>
</html>