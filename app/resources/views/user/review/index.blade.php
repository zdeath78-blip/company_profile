@extends('user.layout')

@section('content')

<div class="section-actions">
    <div>
        <div class="page-title">💬 Review Saya</div>
        <div class="page-sub">Semua feedback kamu ke restoran</div>
    </div>

    <a href="{{ route('user.review.create') }}" class="btn btn-primary btn-review">
        + Tambah Review
    </a>
</div>

<div class="review-list">

@foreach($reviews as $review)

<div class="review-card">

    <div style="display:flex; justify-content:space-between;">

        <strong>{{ $review->menu->nama_menu }}</strong>

        <span class="rating">
            ⭐ {{ $review->rating }}/5
        </span>

    </div>

    <p style="margin-top:8px; color:#6b7280;">
        {{ $review->komentar }}
    </p>

</div>

@endforeach

</div>

@endsection