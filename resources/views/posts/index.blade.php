@extends('layouts.app')

@section('title', 'Beranda - Blog Berita')

@section('content')
<div class="container">
    <h1 class="page-title">Berita Terbaru</h1>

    <div class="post-list">
        @forelse ($posts as $post)
            <article class="post-card">
                <a href="{{ route('posts.show', $post->slug) }}">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="post-card-image" onerror="this.onerror=null;this.src='https://placehold.co/800x400/cccccc/ffffff?text=Image+Not+Found';">
                    <div class="post-card-content">
                        <h2 class="post-card-title">{{ $post->title }}</h2>
                        <p>{{ Str::limit(strip_tags($post->content), 100) }}</p>
                        <span class="read-more">Baca Selengkapnya &rarr;</span>
                    </div>
                </a>
            </article>
        @empty
            <p>Belum ada berita yang dipublikasikan.</p>
        @endforelse
    </div>
</div>
@endsection