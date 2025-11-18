<?php

namespace App\Http\Controllers;

use App\Models\konsumen;
use Illuminate\Http\Request;

class KonsumenController extends Controller
{
    // GET /konsumen
    public function index()
    {
        $konsumens = konsumen::all();
        return view('konsumen.index', compact('konsumens'));
    }

    // GET /konsumen/create
    public function create()
    {
        return view('konsumen.create');
    }

    // POST /konsumen
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'usia' => 'required|string|max:50',
            'ttl'  => 'required|string|min:0',
            'jeniskelamin'   => 'required|string|max:255',
            'alamat'    => 'required|string|max:100',
        ]);

        konsumen::create($validated);

        return redirect()->route('konsumen.index')
            ->with('success', 'Data konsumen berhasil ditambahkan.');
    }

    // GET /konsumen/{konsumen}/edit
    public function edit(konsumen $konsumen)
    {
        // dd(test);
        return view('konsumen.edit', compact('konsumen'));
    }

    // PUT/PATCH /konsumen/{konsumen}
    public function update(Request $request, konsumen $konsumen)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'usia' => 'required|string|max:50',
            'ttl'  => 'required|string|min:0',
            'jeniskelamin'   => 'required|string|max:255',
            'alamat'    => 'required|string|max:100',
        ]);

        $konsumen->update($validated);

        return redirect()->route('konsumen.index')
            ->with('success', 'Data konsumen berhasil diupdate.');
    }

    // DELETE /konsumen/{konsumen}
    public function destroy(konsumen $konsumen)
    {
        $konsumen->delete();

        return redirect()->route('konsumen.index')
            ->with('success', 'Data konsumen berhasil dihapus.');
    }
}
