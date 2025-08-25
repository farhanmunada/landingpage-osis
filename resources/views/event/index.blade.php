@extends('layouts.app')

@section('title', 'Event - Landing Page')

@section('content')
    <div class="container py-5">
        <section class="section">
            <div class="cards-grid">
                @forelse ($events as $event)
                    <a href="{{ route('event.show', $event->id) }}" class="card">
                        <div class="card-image">
                            @if ($event->gambar)
                                <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_kegiatan }}">
                            @else
                                🎉
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $event->nama_kegiatan }}</h3>
                            <p class="card-excerpt">{{ $event->lokasi }}</p>
                            <div class="card-meta">
                                <span class="card-category">Event</span>
                                <span>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p>Belum ada event tersedia.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $events->links() }}
            </div>
        </section>
    </div>
@endsection
