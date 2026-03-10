<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestasi;
use App\Models\Biodata;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasis = Prestasi::with('biodata')->orderBy('created_at', 'desc')->get();
        $tahunList = Prestasi::select('tahun')->distinct()->orderBy('tahun', 'desc')->get();
        return view('admin.prestasi.index', compact('prestasis', 'tahunList'));
    }

    public function create()
    {
        $biodatas = Biodata::orderBy('nama')->get();
        return view('admin.prestasi.create', compact('biodatas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'biodata_id' => 'required|exists:biodatas,id',
            'judul'      => 'required|string|max:255',
            'institusi'  => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
            'keterangan' => 'nullable|string',
        ], [
            'biodata_id.required' => 'Pemilik wajib dipilih.',
            'biodata_id.exists'   => 'Biodata tidak ditemukan.',
            'judul.required'      => 'Judul prestasi wajib diisi.',
            'institusi.required'  => 'Institusi wajib diisi.',
            'tahun.required'      => 'Tahun wajib diisi.',
            'tahun.integer'       => 'Tahun harus berupa angka.',
        ]);

        Prestasi::create($request->only(['biodata_id','judul','institusi','tahun','keterangan']));

        return redirect()->route('prestasi.index')->with('success', 'Prestasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $biodatas = Biodata::orderBy('nama')->get();
        return view('admin.prestasi.edit', compact('prestasi', 'biodatas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'biodata_id' => 'required|exists:biodatas,id',
            'judul'      => 'required|string|max:255',
            'institusi'  => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
            'keterangan' => 'nullable|string',
        ], [
            'biodata_id.required' => 'Pemilik wajib dipilih.',
            'judul.required'      => 'Judul prestasi wajib diisi.',
            'institusi.required'  => 'Institusi wajib diisi.',
            'tahun.required'      => 'Tahun wajib diisi.',
        ]);

        $prestasi = Prestasi::findOrFail($id);
        $prestasi->update($request->only(['biodata_id','judul','institusi','tahun','keterangan']));

        return redirect()->route('prestasi.index')->with('success', 'Prestasi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $prestasi->delete();

        return redirect()->route('prestasi.index')->with('success', 'Prestasi berhasil dihapus!');
    }

    public function filter(Request $request)
{
    $tahun = $request->tahun;

    $prestasis = Prestasi::with('biodata')
        ->when($tahun, function ($query) use ($tahun) {
            $query->where('tahun', $tahun);
        })
        ->orderBy('created_at', 'desc')
        ->get();

    $tahunList = Prestasi::select('tahun')->distinct()->orderBy('tahun', 'desc')->get();

    return view('admin.prestasi.index', compact('prestasis', 'tahunList', 'tahun'));
}
}