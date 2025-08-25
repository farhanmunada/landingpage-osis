<?php

namespace App\Http\Controllers;

use App\Models\Proker;
use App\Models\ProkerCategory;
use Illuminate\Http\Request;

class ProkerController extends Controller
{
    public function index(Request $request)
    {
        $query = Proker::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $prokers = $query->latest()->paginate(6);
        $prokers->appends($request->all()); // Ini pengganti withQueryString()

        $categories = ProkerCategory::all();

        return view('proker.index', compact('prokers', 'categories'));
    }

    public function kategori($slug)
    {
        $category = ProkerCategory::where('slug', $slug)->firstOrFail();
        $prokers = $category->prokers()->latest()->paginate(6);
        $categories = ProkerCategory::all();

        return view('proker.index', compact('prokers', 'categories', 'category'));
    }

    public function show($slug)
    {
        $proker = Proker::where('slug', $slug)->firstOrFail();
        return view('proker.show', compact('proker'));
    }
}
