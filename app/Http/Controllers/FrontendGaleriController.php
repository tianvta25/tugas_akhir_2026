<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class FrontendGaleriController extends Controller
{
    // Halaman daftar semua galeri
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12);
        return view('frontend.galeri.index', compact('galeris'));
    }

    // Halaman detail 1 album galeri
    public function show(Galeri $galeri)
    {
        $galeri->load('fotos');
        return view('frontend.galeri.show', compact('galeri'));
    }
}
