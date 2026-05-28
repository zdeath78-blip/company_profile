@extends('admin.layout')

@section('content')

<h1>Dashboard Admin</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total User</h5>
                <p class="card-text">{{ $totalUser }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Menu</h5>
                <p class="card-text">{{ $totalMenu }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Order</h5>
                <p class="card-text">{{ $totalOrder }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Booking</h5>
                <p class="card-text">{{ $totalBooking }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Review</h5>
                <p class="card-text">{{ $totalReview }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Pendapatan</h5>
                <p class="card-text">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

@endsection