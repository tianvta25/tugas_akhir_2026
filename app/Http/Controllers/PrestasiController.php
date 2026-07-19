<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestasi;

class PrestasiController extends Controller
{
    // ── INDEX ──────────────────────────────
    public function index()
    {
        $prestasi = Prestasi::latest()->paginate(10);
        $total    = Prestasi::count();

        return view('admin.prestasi.index', compact('prestasi', 'total'));
    }

    // ── CREATE ─────────────────────────────
    public function create()
    {
        return view('admin.prestasi.create');
    }

    // ── STORE ──────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nama_prestasi' => 'required|string|max:255',
            'tingkat'       => 'required|in:lembaga,kabupaten,provinsi,nasional,internasional',
            'penyelenggara' => 'required|string|max:255',
            'tahun'         => 'required|digits:4|integer|min:2000|max:' . (date('Y') + 1),
            'peringkat'     => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
            'foto'          => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'nama_prestasi', 'penyelenggara', 'tingkat', 'peringkat', 'tahun', 'deskripsi'
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        Prestasi::create($data);

        return redirect()
            ->route('admin.prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan!');
    }

    // ── SHOW ───────────────────────────────
    public function show(Prestasi $prestasi)
    {
        return view('admin.prestasi.show', compact('prestasi'));
    }

    // ── EDIT ───────────────────────────────
    public function edit(Prestasi $prestasi)
    {
        return view('admin.prestasi.edit', compact('prestasi'));
    }

    // ── UPDATE ─────────────────────────────
    public function update(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'nama_prestasi' => 'required|string|max:255',
            'tingkat'       => 'required|in:lembaga,kabupaten,provinsi,nasional,internasional',
            'penyelenggara' => 'required|string|max:255',
            'tahun'         => 'required|digits:4|integer|min:2000|max:' . (date('Y') + 1),
            'peringkat'     => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
            'foto'          => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'nama_prestasi', 'penyelenggara', 'tingkat', 'peringkat', 'tahun', 'deskripsi'
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama kalau ada
            if ($prestasi->foto && \Storage::disk('public')->exists($prestasi->foto)) {
                \Storage::disk('public')->delete($prestasi->foto);
            }

            $data['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        $prestasi->update($data);

        return redirect()
            ->route('admin.prestasi.index')
            ->with('success', 'Prestasi berhasil diperbarui!');
    }

    // ── DESTROY ────────────────────────────
    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();

        return redirect()
            ->route('admin.prestasi.index')
            ->with('success', 'Prestasi berhasil dihapus.');
    }
}
