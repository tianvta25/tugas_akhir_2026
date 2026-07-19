<?php
// app/Http/Controllers/MateriEdukasiController.php

namespace App\Http\Controllers;

use App\Models\MateriEdukasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MateriEdukasiController extends Controller
{
    public function index()
    {
        $materi = MateriEdukasi::latest()->paginate(20);
        $total  = MateriEdukasi::count();
        return view('admin.materi.index', compact('materi', 'total'));
    }

    public function create()
    {
        return view('admin.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'konten'      => 'nullable|string',
            'kategori'    => 'nullable|string|max:100',
            'tingkat'     => 'nullable|string|max:100',
            'status'      => 'required|in:draft,published',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file_materi' => ['nullable', 'file', 'max:51200', function ($attribute, $value, $fail) {
            if ($value) {
        $ext = strtolower($value->getClientOriginalExtension());
        if (!in_array($ext, ['pdf', 'doc', 'docx', 'ppt', 'pptx'])) {
            $fail('Format file materi harus PDF, DOC, DOCX, PPT, atau PPTX.');
        }
    }
}],
            'link_video'  => 'nullable|url|max:500',
        ]);

        $data = $request->except(['thumbnail', 'file_materi']);
        $data['slug']    = Str::slug($request->judul);
        $data['user_id'] = auth()->id();
        $data['views']   = 0;

        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $name = 'thumb_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/materi/thumbnail'), $name);
            $data['thumbnail'] = $name;
        }

        // Upload file materi
        if ($request->hasFile('file_materi')) {
            $file = $request->file('file_materi');
            $name = 'materi_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/materi/files'), $name);
            $data['file_materi'] = $name;
        }

        MateriEdukasi::create($data);

        return redirect()->route('admin.materi.index')
                         ->with('success', 'Materi edukasi berhasil ditambahkan.');
    }

    public function show(MateriEdukasi $materi)
    {
        return view('admin.materi.show', compact('materi'));
    }

    public function edit(MateriEdukasi $materi)
    {
        return view('admin.materi.edit', compact('materi'));
    }

    public function update(Request $request, MateriEdukasi $materi)
    {
        $request->validate([
            'file' => 'nullable|file|max:51200',
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'konten'      => 'nullable|string',
            'kategori'    => 'nullable|string|max:100',
            'tingkat'     => 'nullable|string|max:100',
            'status'      => 'required|in:draft,published',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file_materi' => ['nullable', 'file', 'max:51200', function ($attribute, $value, $fail) {
    if ($value) {
        $ext = strtolower($value->getClientOriginalExtension());
        if (!in_array($ext, ['pdf', 'doc', 'docx', 'ppt', 'pptx'])) {
            $fail('Format file materi harus PDF, DOC, DOCX, PPT, atau PPTX.');
        }
    }
}],
            'link_video'  => 'nullable|url|max:500',
        ]);

        $data = $request->except(['thumbnail', 'file_materi']);
        $data['slug'] = Str::slug($request->judul);

        // Upload thumbnail baru
        if ($request->hasFile('thumbnail')) {
            if ($materi->thumbnail && file_exists(public_path('uploads/materi/thumbnail/' . $materi->thumbnail))) {
                unlink(public_path('uploads/materi/thumbnail/' . $materi->thumbnail));
            }
            $file = $request->file('thumbnail');
            $name = 'thumb_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/materi/thumbnail'), $name);
            $data['thumbnail'] = $name;
        }

        // Upload file materi baru
        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi && file_exists(public_path('uploads/materi/files/' . $materi->file_materi))) {
                unlink(public_path('uploads/materi/files/' . $materi->file_materi));
            }
            $file = $request->file('file_materi');
            $name = 'materi_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/materi/files'), $name);
            $data['file_materi'] = $name;
        }

        $materi->update($data);

        return redirect()->route('admin.materi.index')
                         ->with('success', 'Materi edukasi berhasil diperbarui.');
    }

    public function destroy(MateriEdukasi $materi)
    {
        if ($materi->thumbnail && file_exists(public_path('uploads/materi/thumbnail/' . $materi->thumbnail))) {
            unlink(public_path('uploads/materi/thumbnail/' . $materi->thumbnail));
        }
        if ($materi->file_materi && file_exists(public_path('uploads/materi/files/' . $materi->file_materi))) {
            unlink(public_path('uploads/materi/files/' . $materi->file_materi));
        }

        $materi->delete();

        return redirect()->route('admin.materi.index')
                         ->with('success', 'Materi edukasi berhasil dihapus.');
    }
}
