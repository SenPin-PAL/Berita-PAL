@extends('layouts.app')

@section('title', 'Semua Berita')

@section('content')
{{-- Konten langsung dimulai dengan container grid berita --}}
<div class="news-grid-container">
    <h1 class="page-title" style="margin-top: 40px; margin-bottom: 40px;">Semua Berita</h1>

    @if($posts->count())
        <div class="news-grid">
            @foreach($posts as $post)
                <article class="news-card">
                    <a href="{{ route('posts.show', $post->slug) }}">
                        <div class="news-card-image-container">
                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="news-card-image" onerror="this.onerror=null;this.src='https://placehold.co/600x400/cccccc/ffffff?text=Image+Not+Found';">
                        </div>
                        <div class="news-card-content">
                            <h2 class="news-card-title">{{ $post->title }}</h2>
                            <p class="news-card-meta">
                                <span>{{ $post->created_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="pagination-container">
            {{ $posts->links() }}
        </div>
    @else
        <p style="text-align: center; font-size: 1.2rem; padding: 50px 0;">Belum ada berita yang dipublikasikan.</p>
    @endif
</div>
@endsection