@extends('layouts.app')

@section('title', $post->title . ' - Blog OSIS SMK 2 Magelang')
@section('description', Str::limit(strip_tags($post->sub_title ?? $post->body), 150))

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="proker-detail">

                    {{-- Meta Info --}}
                    <div class="proker-meta">
                        <strong>Kategori:</strong> {{ $post->categories->pluck('name')->join(', ') ?: 'Umum' }}
                        | {{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}
                    </div>

                    {{-- Judul --}}
                    <h1 class="proker-title">{{ $post->title }}</h1>

                    {{-- Gambar --}}
                    @if ($post->cover_photo_path)
                        <img src="{{ asset('storage/' . $post->cover_photo_path) }}" alt="{{ $post->photo_alt_text }}"
                            class="img-fluid rounded mb-4">
                    @endif

                    {{-- Konten --}}
                    <div class="proker-content">
                        {!! $post->body !!}
                    </div>

                    {{-- Tombol Kembali --}}
                    <a href="{{ route('blog.index') }}" class="btn-back">
                        ← Kembali ke Blog
                    </a>

                </div>

            </div>
        </div>
    </div>
@endsection
