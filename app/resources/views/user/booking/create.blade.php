@extends('user.layout')

@section('content')

<div class="page-title">🍽 Booking Meja</div>
<div class="page-sub">Pilih waktu terbaik untuk makan di restoran kami</div>

<div class="form-card">

    <form action="{{ route('user.booking.store') }}" method="POST">
        @csrf

        <label>Tanggal Booking</label>
        <input type="date" name="booking_date" class="input" required>

        <label>Jam Booking</label>
        <input type="time" name="booking_time" class="input" required>

        <label>Jumlah Orang</label>
        <input type="number" name="jumlah_orang" class="input" min="1" required>

        <button class="btn btn-success btn-booking">
            Booking Sekarang
        </button>

    </form>

</div>

@endsection