@extends('layouts.app')

@section('title', $event->nama_kegiatan . ' - Event')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="proker-detail">
                    <div class="proker-meta">
                        {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }} | {{ $event->lokasi ?? '-' }}
                    </div>

                    <h1 class="proker-title">{{ $event->nama_kegiatan }}</h1>

                    @if ($event->gambar)
                        <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_kegiatan }}"
                            class="img-fluid rounded mb-4">
                    @endif

                    <div class="proker-content">
                        <!-- Jika ada deskripsi tambahan bisa ditambahkan di sini -->
                    </div>

                    <a href="{{ route('event.index') }}" class="btn-back">
                        ← Kembali ke Daftar Event
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
