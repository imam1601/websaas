<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananPublikController extends Controller
{
    public function index()
    {
        $layanans = \App\Models\LayananPublik::all();
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'url_layanan' => 'required|url',
            'icon' => 'nullable|string',
        ]);

        $validated['opd_id'] = config('app.current_opd')->id;

        \App\Models\LayananPublik::create($validated);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(\App\Models\LayananPublik $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, \App\Models\LayananPublik $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'url_layanan' => 'required|url',
            'icon' => 'nullable|string',
        ]);

        $layanan->update($validated);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(\App\Models\LayananPublik $layanan)
    {
        $layanan->delete();
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
