@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
<div class="announcement-container">
    <h1 class="page-title" style="margin-top: 40px; margin-bottom: 40px;">Announcements</h1>

    @if($announcements->count())
        <div class="announcement-grid">
            @foreach($announcements as $announcement)
                <article class="poster-card">
                    <a href="#"> {{-- Nanti bisa diarahkan ke detail jika perlu --}}
                        <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}" class="poster-card-image" onerror="this.onerror=null;this.src='https://placehold.co/400x600/cccccc/ffffff?text=Image+Not+Found';">
                        <div class="poster-card-overlay">
                            <h2 class="poster-card-title">{{ $announcement->title }}</h2>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    @else
        <p style="text-align: center; font-size: 1.2rem; padding: 50px 0;">Belum ada pengumuman yang dipublikasikan.</p>
    @endif
</div>
@endsection