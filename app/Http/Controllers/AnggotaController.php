<?php

namespace App\Http\Controllers;

use App\Models\AnggotaOSIS;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = AnggotaOSIS::orderBy('nama')->paginate(12);
        return view('anggota.index', compact('anggota'));
    }

    public function show($slug)
    {
        $anggota = AnggotaOSIS::where('slug', $slug)->firstOrFail();
        return view('anggota.show', compact('anggota'));
    }
}
