@extends('layouts.app')

@section('title', $anggota->nama . ' - Anggota OSIS')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="proker-detail">
                    <div class="proker-meta">
                        {{ $anggota->jabatan }} | {{ $anggota->kelas ?? '-' }}
                    </div>

                    <h1 class="proker-title">{{ $anggota->nama }}</h1>

                    @if ($anggota->foto)
                        <img src="{{ asset('storage/' . $anggota->foto) }}" alt="{{ $anggota->nama }}"
                            class="img-fluid rounded mb-4">
                    @endif

                    <div class="proker-content">
                        <!-- Bisa ditambahkan deskripsi atau biodata anggota -->
                    </div>

                    <a href="{{ route('anggota.index') }}" class="btn-back">
                        ← Kembali ke Daftar Anggota
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
