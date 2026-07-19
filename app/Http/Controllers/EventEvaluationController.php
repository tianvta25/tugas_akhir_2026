<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventEvaluationController extends Controller
{
    public function create($slug)
{
    $event = Event::where('slug', $slug)->firstOrFail();

    // TAMBAHAN
    if (!$event->buka_evaluasi) {
        abort(404, 'Form evaluasi untuk kegiatan ini belum dibuka.');
    }

    return view('frontend.evaluasi.create', compact('event'));
}

public function store(Request $request, $slug)
{
    $event = Event::where('slug', $slug)->firstOrFail();

    // TAMBAHAN
    if (!$event->buka_evaluasi) {
        abort(404, 'Form evaluasi untuk kegiatan ini belum dibuka.');
    }

    $validated = $request->validate([
            'nama_lengkap'                  => 'required|string|max:255',
            'penilaian_keseluruhan'         => 'required|in:Sangat Baik,Baik,Cukup,Kurang,Sangat Kurang',
            'rating_materi_mudah_dipahami'  => 'required|integer|min:1|max:5',
            'rating_narasumber_menguasai'   => 'required|integer|min:1|max:5',
            'rating_panitia_pelayanan'      => 'required|integer|min:1|max:5',
            'rating_manfaat_kegiatan'       => 'required|integer|min:1|max:5',
            'ikut_kegiatan_selanjutnya'     => 'required|in:YA,Mungkin,Tidak',
            'manfaat_diperoleh'             => 'required|string',
            'saran'                         => 'required|string',
        ]);

        $event->evaluations()->create($validated);

        return redirect()->route('events.show', $event->slug)
            ->with('success', 'Terima kasih atas evaluasinya!');
    }

    // ADMIN: pakai $event biasa (id), diakses dari dashboard admin
    public function index(Event $event)
    {
    $evaluations = $event->evaluations()->latest()->paginate(10);

    $rataRata = [
        'materi'      => round($event->evaluations()->avg('rating_materi_mudah_dipahami'), 1),
        'narasumber'  => round($event->evaluations()->avg('rating_narasumber_menguasai'), 1),
        'panitia'     => round($event->evaluations()->avg('rating_panitia_pelayanan'), 1),
        'manfaat'     => round($event->evaluations()->avg('rating_manfaat_kegiatan'), 1),
    ];

    $totalEvaluasi = $event->evaluations()->count();

    $distribusiPenilaian = $event->evaluations()
        ->select('penilaian_keseluruhan', \DB::raw('count(*) as total'))
        ->groupBy('penilaian_keseluruhan')
        ->pluck('total', 'penilaian_keseluruhan');

    $distribusiIkutLagi = $event->evaluations()
        ->select('ikut_kegiatan_selanjutnya', \DB::raw('count(*) as total'))
        ->groupBy('ikut_kegiatan_selanjutnya')
        ->pluck('total', 'ikut_kegiatan_selanjutnya');

    return view('admin.evaluasi.index', compact(
        'event', 'evaluations', 'rataRata', 'totalEvaluasi',
        'distribusiPenilaian', 'distribusiIkutLagi'
    ));
    }
    // ADMIN: daftar semua event beserta jumlah evaluasi masuk
    public function adminIndex()
    {
        $events = Event::withCount('evaluations')
            ->latest('tanggal_mulai')
            ->paginate(12);

        return view('admin.evaluasi.list', compact('events'));
    }
    // EXPORT: unduh semua evaluasi kegiatan dalam bentuk CSV
public function export(Event $event)
{
    $evaluations = $event->evaluations()->latest()->get();

    $filename = 'evaluasi-' . $event->slug . '-' . now()->format('Ymd_His') . '.csv';

    $headers = [
        'Content-Type'        => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    $callback = function () use ($evaluations) {
        $handle = fopen('php://output', 'w');
        fputs($handle, "\xEF\xBB\xBF"); // BOM biar Excel baca UTF-8 dengan benar

        fputcsv($handle, [
            'Nama', 'Penilaian Umum', 'Materi', 'Narasumber', 'Panitia', 'Manfaat',
            'Ikut Lagi?', 'Manfaat Diperoleh', 'Saran', 'Waktu Mengisi',
        ]);

        foreach ($evaluations as $e) {
            fputcsv($handle, [
                $e->nama_lengkap,
                $e->penilaian_keseluruhan,
                $e->rating_materi_mudah_dipahami,
                $e->rating_narasumber_menguasai,
                $e->rating_panitia_pelayanan,
                $e->rating_manfaat_kegiatan,
                $e->ikut_kegiatan_selanjutnya,
                $e->manfaat_diperoleh,
                $e->saran,
                $e->created_at->format('d-m-Y H:i'),
            ]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}
}
