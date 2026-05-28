@extends('user.layout')

@section('content')

<div class="section-actions">
    <div>
        <div class="page-title">📅 Riwayat Booking</div>
        <div class="page-sub">Kelola semua booking meja kamu</div>
    </div>

    <a href="{{ route('user.booking.create') }}" class="btn btn-primary btn-booking">
        + Booking Meja
    </a>
</div>

<div class="table-card">

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Orang</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @foreach($bookings as $booking)
        <tr>

            <td>{{ $loop->iteration }}</td>
            <td>{{ $booking->booking_date }}</td>
            <td>{{ $booking->booking_time }}</td>
            <td>{{ $booking->jumlah_orang }}</td>

            <td>
                <span class="badge {{ $booking->status }}">
                    {{ $booking->status }}
                </span>
            </td>

            <td>
                @if($booking->status == 'pending')
                    <form action="{{ route('user.booking.cancel', $booking->id) }}" method="POST">
                        @csrf
                        <button class="btn-success" style="background:#ef4444;">
                            Cancel
                        </button>
                    </form>
                @else
                    <span style="color:#9ca3af;">-</span>
                @endif
            </td>

        </tr>
        @endforeach

        </tbody>

    </table>

</div>

@endsection