<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();

        return view('admin.kontak.index', compact('kontak'));
    }

    public function edit()
    {
        $kontak = Kontak::firstOrNew([]);

        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'alamat'    => 'nullable|string',
            'telepon'   => 'nullable|string|max:20',
            'whatsapp'  => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'website'   => 'nullable|url|max:255',
            'instagram' => 'nullable|string|max:255',
            'facebook'  => 'nullable|string|max:255',
            'youtube'   => 'nullable|string|max:255',
            'twitter'   => 'nullable|string|max:255',
        ]);

        $kontak = Kontak::firstOrNew([]);
        $kontak->fill($request->all());
        $kontak->save();

        return redirect()->route('admin.kontak.index')
                         ->with('success', 'Kontak berhasil diperbarui.');
    }
}
