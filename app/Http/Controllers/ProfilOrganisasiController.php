<?php

namespace App\Http\Controllers;

use App\Models\ProfilOrganisasi;
use Illuminate\Http\Request;

class ProfilOrganisasiController extends Controller
{
    /**
     * Tampilkan halaman profil organisasi.
     */
    public function index()
    {
        // Ambil data profil pertama, kalau belum ada buat baru (data tunggal)
        $profil = ProfilOrganisasi::first();

        return view('admin.profil.index', compact('profil'));
    }

    /**
     * Tampilkan form edit profil.
     */
    public function edit()
    {
        $profil = ProfilOrganisasi::firstOrNew([]);

        return view('admin.profil.edit', compact('profil'));
    }
public function destroy()
{
    \App\Models\ProfilOrganisasi::query()->delete();

    return redirect()->route('admin.profil.index')
                 ->with('success', 'Profil komunitas berhasil dihapus.');
}
    /**
     * Simpan perubahan profil ke database.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'sejarah'         => 'nullable|string',
            'visi'            => 'nullable|string',
            'misi'            => 'nullable|string',
            'wilayah_binaan'  => 'nullable|string',
            'alamat'          => 'nullable|string|max:255',
            'telepon'         => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:255',
            'website'         => 'nullable|url|max:255',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            ], [
    'nama_komunitas.required' => 'Nama komunitas wajib diisi.',
    'email.email'              => 'Format email tidak valid.',
    'website.url'              => 'Format URL website tidak valid.',
    'logo.image'               => 'File logo harus berupa gambar.',
    'logo.max'                 => 'Ukuran logo maksimal 2MB.',
]);

        // Ambil profil atau buat baru kalau belum ada
        $profil = ProfilOrganisasi::firstOrNew([]);

        $profil->fill($request->except('logo'));

        // Handle upload logo
        if ($request->hasFile('logo')) {
            // Hapus logo lama kalau ada
            if ($profil->logo && file_exists(public_path('uploads/logo/' . $profil->logo))) {
                unlink(public_path('uploads/logo/' . $profil->logo));
            }

            $file     = $request->file('logo');
            $fileName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/logo'), $fileName);

            $profil->logo = $fileName;
        }

        $profil->save();

        return redirect()->route('admin.profil.index')
                         ->with('success', 'Profil organisasi berhasil diperbarui.');
    }
}
