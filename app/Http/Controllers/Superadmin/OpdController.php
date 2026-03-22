<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $opds = \App\Models\Opd::all();
        return view('superadmin.opd.index', compact('opds'));
    }

    public function create()
    {
        return view('superadmin.opd.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_opd' => 'required|string|max:255',
            'subdomain' => 'required|string|max:50|unique:opds',
            'alamat' => 'nullable|string',
            'warna_tema' => 'nullable|string|max:20',
        ]);

        \App\Models\Opd::create($validated);

        return redirect()->route('superadmin.opd.index')->with('success', 'OPD berhasil dibuat.');
    }

    public function edit(\App\Models\Opd $opd)
    {
        return view('superadmin.opd.edit', compact('opd'));
    }

    public function update(Request $request, \App\Models\Opd $opd)
    {
        $validated = $request->validate([
            'nama_opd' => 'required|string|max:255',
            'subdomain' => 'required|string|max:50|unique:opds,subdomain,' . $opd->id,
            'alamat' => 'nullable|string',
            'warna_tema' => 'nullable|string|max:20',
        ]);

        $opd->update($validated);

        return redirect()->route('superadmin.opd.index')->with('success', 'OPD berhasil diperbarui.');
    }

    public function destroy(\App\Models\Opd $opd)
    {
        $opd->delete();
        return redirect()->route('superadmin.opd.index')->with('success', 'OPD berhasil dihapus.');
    }
}
