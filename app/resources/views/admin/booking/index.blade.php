@extends('admin.layout')

@section('content')

<h3>Data Booking</h3>

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>User</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Jumlah Orang</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($bookings as $booking)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $booking->user->name }}</td>

        <td>{{ $booking->booking_date }}</td>

        <td>{{ $booking->booking_time }}</td>

        <td>{{ $booking->jumlah_orang }}</td>

        <td>
            <span class="badge bg-
                @if($booking->status == 'pending') warning
                @elseif($booking->status == 'diterima') success
                @else danger
                @endif
            ">
                {{ $booking->status }}
            </span>
        </td>

        <td>

    @if($booking->status == 'pending')

        <!-- ACCEPT -->
        <form action="{{ route('admin.booking.accept', $booking->id) }}"
              method="POST"
              class="d-inline">

            @csrf

            <button class="btn btn-success btn-sm">
                Terima
            </button>

        </form>

        <!-- REJECT -->
        <form action="{{ route('admin.booking.reject', $booking->id) }}"
              method="POST"
              class="d-inline">

            @csrf

            <button class="btn btn-danger btn-sm">
                Tolak
            </button>

        </form>

    @else

        <span class="text-muted">
            {{ $booking->status }}
        </span>

    @endif

  <!-- DELETE (SELALU ADA) -->
    <form action="{{ route('admin.booking.delete', $booking->id) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('Yakin ingin menghapus booking ini?')">

        @csrf
        @method('DELETE')

        <button class="btn btn-dark btn-sm">
            Hapus
        </button>

</td>
            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection