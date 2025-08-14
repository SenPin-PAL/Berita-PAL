@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container article-container">
    <article class="post-full">
        <header class="post-full-header">
            <h1 class="post-full-title">{{ $post->title }}</h1>
            <p class="post-full-meta">
                Dipublikasikan pada {{ $post->created_at->format('d F Y') }}
            </p>
        </header>

        <figure class="post-full-image">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" onerror="this.onerror=null;this.src='https://placehold.co/1200x600/cccccc/ffffff?text=Image+Not+Found';">
        </figure>

        <section class="post-full-content">
            {!! nl2br(e($post->content)) !!}
        </section>
    </article>

    <div class="back-link-container">
        <a href="{{ route('posts.index') }}" class="back-link">&larr; Kembali ke Daftar Berita</a>
    </div>
</div>
@endsection