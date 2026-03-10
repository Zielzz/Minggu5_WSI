<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestasiQueryController extends Controller
{
    public function index()
    {
        $prestasis = DB::table('prestasis')
            ->join('biodatas', 'prestasis.biodata_id', '=', 'biodatas.id')
            ->select('prestasis.*', 'biodatas.nama as nama_pemilik', 'biodatas.pekerjaan as pekerjaan_pemilik')
            ->orderBy('prestasis.created_at', 'desc')
            ->get();
        $tahunList = DB::table('prestasis')->select('tahun')->distinct()->orderBy('tahun', 'desc')->get();
        return view('admin.prestasi_query.index', compact('prestasis', 'tahunList'));
    }

    public function create()
    {
        $biodatas = DB::table('biodatas')->orderBy('nama')->get();
        return view('admin.prestasi_query.create', compact('biodatas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'biodata_id' => 'required|exists:biodatas,id',
            'judul'      => 'required|string|max:255',
            'institusi'  => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
            'keterangan' => 'nullable|string',
        ]);

        DB::table('prestasis')->insert([
            'biodata_id'  => $request->biodata_id,
            'judul'       => $request->judul,
            'institusi'   => $request->institusi,
            'tahun'       => $request->tahun,
            'keterangan'  => $request->keterangan,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('prestasi.query.index')->with('success', 'Prestasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $prestasi = DB::table('prestasis')->where('id', $id)->first();
        $biodatas = DB::table('biodatas')->orderBy('nama')->get();
        return view('admin.prestasi_query.edit', compact('prestasi', 'biodatas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'biodata_id' => 'required|exists:biodatas,id',
            'judul'      => 'required|string|max:255',
            'institusi'  => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
            'keterangan' => 'nullable|string',
        ]);

        DB::table('prestasis')->where('id', $id)->update([
            'biodata_id'  => $request->biodata_id,
            'judul'       => $request->judul,
            'institusi'   => $request->institusi,
            'tahun'       => $request->tahun,
            'keterangan'  => $request->keterangan,
            'updated_at'  => now(),
        ]);

        return redirect()->route('prestasi.query.index')->with('success', 'Prestasi berhasil diupdate!');
    }

    public function destroy($id)
    {
        DB::table('prestasis')->where('id', $id)->delete();
        return redirect()->route('prestasi.query.index')->with('success', 'Prestasi berhasil dihapus!');
    }

    public function filter(Request $request)
{
    $tahun = $request->tahun;

    $prestasis = DB::table('prestasis')
        ->join('biodatas', 'prestasis.biodata_id', '=', 'biodatas.id')
        ->select('prestasis.*', 'biodatas.nama as nama_pemilik', 'biodatas.pekerjaan as pekerjaan_pemilik')
        ->when($tahun, function ($query) use ($tahun) {
            $query->where('prestasis.tahun', $tahun);
        })
        ->orderBy('prestasis.created_at', 'desc')
        ->get();

    $tahunList = DB::table('prestasis')->select('tahun')->distinct()->orderBy('tahun', 'desc')->get();

    return view('admin.prestasi_query.index', compact('prestasis', 'tahunList', 'tahun'));
}
}