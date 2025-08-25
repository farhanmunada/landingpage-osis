@extends('layouts.app')

@section('title', $proker->judul . ' - Proker OSIS SMK 2 Magelang')
@section('description', Str::limit(strip_tags($proker->deskripsi), 150))

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="proker-detail">

                    {{-- Meta Info --}}
                    <div class="proker-meta">
                        <strong>Kategori:</strong>
                        @if ($proker->categories->count())
                            {{ $proker->categories->pluck('name')->join(', ') }}
                        @else
                            Umum
                        @endif
                        |
                        {{ $proker->tanggal_mulai ? \Carbon\Carbon::parse($proker->tanggal_mulai)->format('d M Y') : $proker->created_at->format('d M Y') }}
                    </div>

                    {{-- Judul --}}
                    <h1 class="proker-title">{{ $proker->judul }}</h1>

                    {{-- Gambar --}}
                    @if ($proker->foto)
                        <img src="{{ asset('storage/' . $proker->foto) }}" alt="{{ $proker->judul }}"
                            class="img-fluid rounded mb-4">
                    @endif

                    {{-- Deskripsi --}}
                    <div class="proker-content">
                        {!! nl2br(e($proker->deskripsi)) !!}
                    </div>

                    {{-- Tombol Kembali --}}
                    <a href="{{ route('proker.index') }}" class="btn-back">
                        ← Kembali ke Daftar Proker
                    </a>

                </div>

            </div>
        </div>
    </div>
@endsection
