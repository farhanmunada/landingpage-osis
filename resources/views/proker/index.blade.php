@extends('layouts.app')

@section('title', 'Program Kerja - OSIS SMK 2 Magelang')

@section('content')
    <section class="page-header">
        <h1>Program Kerja OSIS</h1>
        <p>Daftar seluruh program kerja OSIS SMK 2 Magelang berdasarkan kategori</p>
    </section>

    <div class="container">
        <div class="search-filter">
            <div class="search-wrapper">
                <!-- Kategori (kiri) -->
                <form method="GET" action="{{ route('proker.index') }}" class="flex-grow-1">
                    <select name="category" class="category-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories ?? [] as $category)
                            <option value="{{ $category->slug }}"
                                {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Search (kanan) -->
                <form method="GET" action="{{ route('proker.index') }}" class="search-input">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" placeholder="Cari program kerja..."
                        value="{{ request('search') }}">
                </form>
            </div>
        </div>

        <section class="section">
            <div class="cards-grid">
                @forelse ($prokers ?? [] as $proker)
                    <a href="{{ route('proker.show', $proker->slug) }}" class="card">
                        <div class="card-image">
                            @if ($proker->foto)
                                <img src="{{ asset('storage/' . $proker->foto) }}" alt="{{ $proker->judul }}">
                            @else
                                🚀
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $proker->judul }}</h3>
                            <p class="card-excerpt">{{ $proker->deskripsi }}</p>
                            <div class="card-meta">
                                <span class="card-category">{{ ucfirst($proker->status) }}</span>
                                <span>
                                    {{ $proker->tanggal_mulai ? \Carbon\Carbon::parse($proker->tanggal_mulai)->format('d M Y') : '-' }}
                                    -
                                    {{ $proker->tanggal_selesai ? \Carbon\Carbon::parse($proker->tanggal_selesai)->format('d M Y') : '-' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p>Belum ada program kerja tersedia.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $prokers->links() }}
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        function filterProker(category) {
            // Implement AJAX filtering by category
        }

        function searchProker(keyword) {
            // Implement AJAX search
        }
    </script>
@endpush
