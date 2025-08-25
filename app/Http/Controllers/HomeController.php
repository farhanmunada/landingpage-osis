<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Firefly\FilamentBlog\Models\Post;
use App\Models\Proker;
use App\Models\Event;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil data dari cache selama 30 menit untuk performa
        $data = Cache::remember('home_page_data', 30, function () {
            return [
                'blog_highlights' => $this->getBlogHighlights(),
                'program_highlights' => $this->getProgramHighlights(),
                'event_highlights' => $this->getEventHighlights(),
                'stats' => $this->getStatistics(),
            ];
        });

        return view('home', $data);
    }

    private function getBlogHighlights()
    {
        return Post::whereNotNull('published_at') // hanya yang sudah dipublish
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get([
                'id',
                'title',
                'slug',
                'sub_title',
                'body',
                'cover_photo_path',
                'photo_alt_text',
                'user_id',
                'published_at'
            ]);
    }

    private function getProgramHighlights()
    {
        // Ambil 3 program terbaru
        return Proker::orderBy('created_at', 'desc')
            ->limit(3)
            ->get([
                'id',
                'judul',
                'slug',
                'deskripsi',
                'foto',
                'status',
                'tanggal_mulai',
                'tanggal_selesai'
            ]);
    }

    private function getEventHighlights()
    {
        $events = Event::where('tanggal', '>=', now())
            ->orderBy('tanggal', 'asc')
            ->limit(3)
            ->get();

        if ($events->isEmpty()) {
            $events = Event::orderBy('tanggal', 'desc')
                ->limit(3)
                ->get();
        }

        return $events;
    }

    private function getStatistics()
    {
        return [
            'total_blog' => DB::table('fblog_posts')->count(),
            'total_programs' => DB::table('prokers')->count(),
            'total_events' => DB::table('events')->count(),
            'total_osis' => DB::table('anggota_o_s_i_s')->where('tampilan', 1)->count(),
        ];
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255'
        ]);

        // Simpan email ke DB atau kirim ke service newsletter
        DB::table('newsletters')->insert([
            'email' => $request->email,
            'created_at' => now()
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Email Anda telah terdaftar untuk newsletter.'
            ]);
        }

        return back()->with('success', 'Terima kasih! Email Anda telah terdaftar untuk newsletter.');
    }
}
