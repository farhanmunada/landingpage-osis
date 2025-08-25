@extends('layouts.app')

@section('title', 'Blog / Berita - OSIS SMK 2 Magelang')

@section('content')
    <section class="page-header">
        <h1>Blog / Berita OSIS</h1>
        <p>Daftar seluruh artikel blog dan berita OSIS SMK 2 Magelang</p>
    </section>

    <div class="container">
        <div class="search-filter">
            <div class="search-wrapper">
                <!-- Kategori -->
                <form method="GET" action="{{ route('blog.index') }}" class="flex-grow-1">
                    <select name="category" class="category-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}"
                                {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Search -->
                <form method="GET" action="{{ route('blog.index') }}" class="search-input">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" placeholder="Cari artikel..." value="{{ request('search') }}">
                </form>
            </div>
        </div>

        <section class="section">
            <div class="cards-grid">
                @forelse ($posts as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="card">
                        <div class="card-image">
                            @if ($post->cover_photo_path)
                                <img src="{{ asset('storage/' . $post->cover_photo_path) }}"
                                    alt="{{ $post->photo_alt_text }}">
                            @else
                                📰
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $post->title }}</h3>
                            <p class="card-excerpt">{{ Str::limit(strip_tags($post->sub_title ?? $post->body), 120) }}</p>
                            <div class="card-meta">
                                <span
                                    class="card-category">{{ $post->categories->pluck('name')->join(', ') ?: 'Umum' }}</span>
                                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p>Belum ada artikel tersedia.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        </section>
    </div>
@endsection
