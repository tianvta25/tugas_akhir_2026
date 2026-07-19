<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // Daftar semua pendaftaran (semua event)
    public function index(Request $request)
    {
        $pendaftaran = Registration::with(['event'])
            ->when($request->event_id, fn($q) => $q->where('event_id', $request->event_id))
            ->when($request->search, fn($q) => $q->where(function($q2) use ($request) {
                $q2->where('nama', 'like', "%{$request->search}%")
                   ->orWhere('email', 'like', "%{$request->search}%")
                   ->orWhere('no_hp', 'like', "%{$request->search}%");
            }))
            ->latest()
            ->paginate(15);
        $events = Event::orderBy('tanggal_mulai', 'desc')->get();
        $request->user()->update(['notif_pendaftaran_last_seen_at' => now()]);
        return view('admin.pendaftaran.index', compact('pendaftaran', 'events'));
    }

    // Daftar pendaftar per event tertentu
    public function show(Event $event)
    {
        $pendaftaran = Registration::where('event_id', $event->id)
            ->latest()
            ->paginate(15);
        return view('admin.pendaftaran.show', compact('event', 'pendaftaran'));
    }

    // Hapus satu pendaftar
    public function destroy(Registration $pendaftaran)
    {
        $eventSlug = $pendaftaran->event->slug ?? null;
        $pendaftaran->delete();
        return back()->with('success', 'Data pendaftar berhasil dihapus.');
    }

    // Export daftar peserta per event ke CSV
    public function export(Event $event)
    {
        $pendaftaran = Registration::where('event_id', $event->id)->latest()->get();
        $filename = 'pendaftar-' . $event->slug . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        $callback = function () use ($pendaftaran, $event) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Lengkap', 'Email', 'No HP/WA', 'Usia', 'Tanggal Daftar']);
            foreach ($pendaftaran as $i => $p) {
                fputcsv($file, [
                    $i + 1,
                    $p->nama,
                    $p->email,
                    $p->no_hp,
                    $p->usia . ' tahun',
                    $p->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // Export SEMUA pendaftar (dari halaman index), menghormati filter aktif
    public function exportAll(Request $request)
    {
        $pendaftaran = Registration::with('event')
            ->when($request->event_id, fn($q) => $q->where('event_id', $request->event_id))
            ->when($request->search, fn($q) => $q->where(function($q2) use ($request) {
                $q2->where('nama', 'like', "%{$request->search}%")
                   ->orWhere('email', 'like', "%{$request->search}%")
                   ->orWhere('no_hp', 'like', "%{$request->search}%");
            }))
            ->latest()
            ->get();

        $filename = 'pendaftaran-' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($pendaftaran) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['No', 'Nama Lengkap', 'Email', 'No HP/WA', 'Usia', 'Event', 'Tanggal Daftar']);

            foreach ($pendaftaran as $i => $p) {
                fputcsv($file, [
                    $i + 1,
                    $p->nama,
                    $p->email,
                    $p->no_hp,
                    $p->usia . ' tahun',
                    $p->event->judul ?? '-',
                    $p->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
