<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventFrontendController extends Controller
{
    /**
     * Halaman daftar events untuk publik.
     * Hanya menampilkan event yang berstatus 'published'.
     */
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $filter   = $request->query('filter', 'semua'); // semua | mendatang | selesai

        $query = Event::published()->latest('tanggal_mulai');

        // Filter kategori
        if ($kategori && in_array($kategori, ['Konservasi', 'Edukasi', 'Kreativitas', 'Lainnya'])) {
            $query->where('kategori', $kategori);
        }

        // Filter waktu
        if ($filter === 'mendatang') {
            $query->upcoming();
        } elseif ($filter === 'selesai') {
            $query->past();
        }

        $events        = $query->paginate(9);
        $kategoris     = ['Konservasi', 'Edukasi', 'Kreativitas', 'Lainnya'];
        $totalEvents   = Event::published()->count();
        $mendatang     = Event::published()->upcoming()->count();

        return view('frontend.events.index', compact(
            'events', 'kategoris', 'kategori', 'filter', 'totalEvents', 'mendatang'
        ));
    }

    /**
     * Detail event untuk publik.
     */
    public function show($slug)
{
    $event = Event::published()->where('slug', $slug)->firstOrFail();

    $relatedEvents = Event::published()
        ->where('kategori', $event->kategori)
        ->where('id', '!=', $event->id)
        ->latest('tanggal_mulai')
        ->take(3)
        ->get();

    $galeriKegiatan = $event->galeris()->where('status', 'published')->get();

    return view('frontend.events.show', compact('event', 'relatedEvents', 'galeriKegiatan'));
}
}
