@extends('layouts.app')

@section('title', 'Beranda - OSIS SMK 2 Magelang')
@section('description',
    'OSIS SMK 2 Magelang - Bersama Membangun Generasi Unggul dan Berkarakter. Temukan informasi
    terbaru tentang kegiatan, program kerja, dan acara OSIS.')

@section('styles')
    <style>
        /* ================== Hero Section ================== */
        .hero {
            margin-top: -64px;
            /* Sesuaikan dengan tinggi navbar */
            margin-bottom: 0;
            position: relative;
            min-height: 100vh;
            z-index: 1;
            /* Pastikan lebih rendah dari navbar */
            color: white;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('{{ asset('images/hero.jpg') }}') !important;
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }

        .cta-button {
            display: inline-block;
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .cta-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        @media (max-width:768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero {
                padding: 40px 20px;
                min-height: 100vh;
                /* Ubah dari 70vh ke 100vh untuk mobile */
            }
        }

        /* ================== Responsive ================== */
        @media (max-width:768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero {
                padding: 40px 20px;
                min-height: 100vh;
                /* Ubah dari 70vh ke 100vh untuk mobile */
            }
        }

        /* ================== Sections ================== */
        .section {
            margin-bottom: 80px;
            padding: 40px 0;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2d3748;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        /* ================== Profile Card ================== */
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .profile-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .profile-image {
            flex: 1;
            min-width: 200px;
            height: 250px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            font-weight: bold;
        }

        .profile-text {
            flex: 2;
            min-width: 250px;
        }

        .profile-text h3 {
            font-size: 2rem;
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .profile-text p {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* ================== Cards Grid ================== */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: inherit;
        }

        .card-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: bold;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-content {
            padding: 25px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .card-excerpt {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: #999;
        }

        .card-category {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* ================== Statistics Section ================== */
        .stats-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 80px 0;
            margin: 80px 0;
            color: white;
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* ================== Responsive ================== */
        @media (max-width:768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero {
                padding: 40px 20px;
                min-height: 100vh;
                /* Ubah dari 70vh ke 100vh untuk mobile */
            }

            .profile-card {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
            }
        }
    </style>
@endsection

@section('content')

    {{-- Hero --}}
    <section class="hero">
        <div class="hero-content">
            <h1>OSIS SMK 2 Magelang</h1>
            <p>Bersama Membangun Generasi Unggul dan Berkarakter</p>
            <a href="#profile" class="cta-button">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <div class="container">

        {{-- Visi Misi --}}
        <section id="profile" class="section">
            <h2 class="section-title">Profil OSIS</h2>
            <div class="profile-card">
                <div class="profile-image">OSIS</div>
                <div class="profile-text">
                    <h3>Organisasi Siswa Intra Sekolah</h3>
                    <p>OSIS SMK 2 Magelang adalah wadah pengembangan potensi siswa dalam berorganisasi, berkreasi, dan
                        berinovasi. Kami berkomitmen untuk menciptakan lingkungan sekolah yang kondusif, kreatif, dan
                        inspiratif bagi seluruh siswa SMK 2 Magelang.</p>
                    <p>Visi kami: "Menjadi Organisasi Siswa yang Mandiri, Kreatif, dan Berintegritas".</p>
                </div>
            </div>
        </section>

        {{-- Statistik --}}
        <section class="stats-section">
            <h2 class="section-title" style="color:white;">OSIS SMK 2 Magelang dalam Angka</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['total_students'] ?? '1200+' }}</span>
                    <span class="stat-label">Total Siswa</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['total_programs'] ?? '25+' }}</span>
                    <span class="stat-label">Program Kerja</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['total_events'] ?? '50+' }}</span>
                    <span class="stat-label">Event Tahunan</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['total_achievements'] ?? '15+' }}</span>
                    <span class="stat-label">Prestasi</span>
                </div>
            </div>
        </section>

        {{-- Program Kerja --}}
        <section id="proker" class="section">
            <h2 class="section-title">Program Kerja</h2>
            <div class="cards-grid">
                @forelse($program_highlights ?? [] as $program)
                    <a href="{{ route('proker.show', $program->slug) }}" class="card">
                        <div class="card-image">
                            @if ($program->foto)
                                <img src="{{ asset('storage/' . $program->foto) }}" alt="{{ $program->judul }}">
                            @else
                                🚀
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $program->judul }}</h3>
                            <p class="card-excerpt">{{ $program->deskripsi }}</p>
                            <div class="card-meta">
                                <span class="card-category">{{ ucfirst($program->status) }}</span>
                                <span>
                                    {{ $program->tanggal_mulai ? \Carbon\Carbon::parse($program->tanggal_mulai)->format('d M Y') : '-' }}
                                    -
                                    {{ $program->tanggal_selesai ? \Carbon\Carbon::parse($program->tanggal_selesai)->format('d M Y') : '-' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p>Tidak ada program terbaru.</p>
                @endforelse
            </div>
        </section>

        {{-- Blog --}}
        <section id="blog" class="section">
            <h2 class="section-title">Blog Terkini</h2>
            <div class="cards-grid">
                @forelse($blog_highlights ?? [] as $blog)
                    <a href="{{ route('blog.show', $blog->slug) }}" class="card">
                        <div class="card-image">
                            @if ($blog->cover_photo_path)
                                <img src="{{ asset('storage/' . $blog->cover_photo_path) }}"
                                    alt="{{ $blog->photo_alt_text ?? $blog->title }}">
                            @else
                                📝
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $blog->title }}</h3>
                            <p class="card-excerpt">{{ $blog->excerpt }}</p>
                            <div class="card-meta">
                                <span class="card-category">{{ $blog->category->name ?? 'Blog' }}</span>
                                <span>{{ $blog->created_at ? $blog->created_at->diffForHumans() : '-' }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p>Tidak ada blog terbaru.</p>
                @endforelse
            </div>
        </section>

        {{-- Event --}}
        <section id="event" class="section">
            <h2 class="section-title">Acara Mendatang</h2>
            <div class="cards-grid">
                @forelse($event_highlights ?? [] as $event)
                    <div class="card">
                        <div class="card-image">
                            @if ($event->gambar)
                                <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_kegiatan }}">
                            @else
                                🎉
                            @endif
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $event->nama_kegiatan }}</h3>
                            <p class="card-excerpt">
                                📍 {{ $event->lokasi }}
                            </p>
                            <div class="card-meta">
                                <span class="card-category">Event</span>
                                <span>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Belum ada acara terbaru.</p>
                @endforelse
            </div>
        </section>

    </div>
@endsection
