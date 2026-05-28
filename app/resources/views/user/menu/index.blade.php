@extends('user.layout')

@section('content')

<div class="menu-wrapper fade-in">

    <!-- HEADER -->
    <div class="menu-header">

        <div>
            <h1 class="menu-heading">Menu</h1>
            <p class="menu-sub">Restaurant</p>
        </div>

        <a href="{{ route('cart.index') }}" class="basket-btn">
            🛒 My Basket
        </a>

    </div>

    <!-- SEARCH + FILTER -->
    <div class="menu-tools">

        <!-- SEARCH -->
        <form method="GET" class="search-box">

            <input
                type="text"
                name="search"
                placeholder="Cari makanan..."
                value="{{ request('search') }}"
            >

        </form>

        <!-- CATEGORY -->
        <form method="GET">

            <select name="category_id"
                    onchange="this.form.submit()"
                    class="category-select">

                <option value="">
                    Semua Kategori
                </option>

                @foreach($categories as $cat)

                    <option value="{{ $cat->id }}"
                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>

                        {{ $cat->nama_kategori }}

                    </option>

                @endforeach

            </select>

        </form>

    </div>

    <!-- CATEGORY BUTTON -->
    <div class="category-list">

        <a href="/user/menu"
           class="{{ request('category_id') == null ? 'active-cat' : '' }}">
           Semua
        </a>

        @foreach($categories as $cat)

        <a href="?category_id={{ $cat->id }}"
           class="{{ request('category_id') == $cat->id ? 'active-cat' : '' }}">

            {{ $cat->nama_kategori }}

        </a>

        @endforeach

    </div>

    <!-- MENU GRID -->
    <div class="coffee-grid">

        @foreach($menus as $menu)

        <div class="coffee-card">

            <!-- IMAGE -->
            @if($menu->gambar)

                <img src="{{ asset('storage/' . $menu->gambar) }}"
                     class="coffee-img">

            @else

                <img src="https://source.unsplash.com/400x300/?food"
                     class="coffee-img">

            @endif

            <!-- BODY -->
            <div class="coffee-body">

                <h3>{{ $menu->nama_menu }}</h3>

                <small>
                    {{ $menu->deskripsi ?? '-' }}
                </small>

                <div class="coffee-bottom">

                    <div class="coffee-price">
                        Rp {{ number_format($menu->harga,0,',','.') }}
                    </div>

                    @if($menu->status == 'tersedia')

                    <form action="{{ route('cart.add', $menu->id) }}"
                          method="POST">

                        @csrf

                        <button class="cart-btn">
                            + Cart
                        </button>

                    </form>

                    @else

                        <button class="sold-btn">
                            Habis
                        </button>

                    @endif

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection