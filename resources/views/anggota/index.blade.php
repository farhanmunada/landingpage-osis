@extends('layouts.app')

@section('title', 'Anggota OSIS - SMK 2 Magelang')

@section('content')
    <div class="container py-5">
        <section class="section">
            <div class="cards-grid">
                @forelse ($anggota as $a)
                    <a href="{{ route('anggota.show', $a->slug) }}" class="card">
                        <div class="card-image">
                            @if ($a->foto)
                                <img src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama }}">
                            @else
                                👤
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $a->nama }}</h3>
                            <p class="card-excerpt">{{ $a->jabatan }}</p>
                            <div class="card-meta">
                                <span class="card-category">{{ $a->kelas ?? '-' }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p>Belum ada anggota OSIS tersedia.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $anggota->links() }}
            </div>
        </section>
    </div>
@endsection
