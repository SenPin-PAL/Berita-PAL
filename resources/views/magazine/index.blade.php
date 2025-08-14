@extends('layouts.app')

@section('title', 'E-Magazine')

@section('content')
<div class="magazine-container">
    <h1 class="page-title" style="margin-top: 40px; margin-bottom: 40px;">E-Magazine</h1>

    @if($magazines->count())
        <div class="magazine-grid">
            @foreach($magazines as $magazine)
                <article class="magazine-card">
                    <a href="{{ $magazine->external_link }}" target="_blank" title="Baca {{ $magazine->title }}">
                        <img src="{{ $magazine->cover_image_url }}" alt="{{ $magazine->title }}" class="magazine-card-image" onerror="this.onerror=null;this.src='https://placehold.co/400x550/cccccc/ffffff?text=Cover+Not+Found';">
                        <div class="magazine-card-content">
                            <h2 class="magazine-card-title">{{ $magazine->title }}</h2>
                            <p class="magazine-card-link">https://heyzine.com/flip-book/{{ $magazine->slug }}</p>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    @else
        <p style="text-align: center; font-size: 1.2rem; padding: 50px 0;">Belum ada majalah yang dipublikasikan.</p>
    @endif
</div>
@endsection