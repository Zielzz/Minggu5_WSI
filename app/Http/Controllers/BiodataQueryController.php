<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BiodataQueryController extends Controller
{
    public function index()
    {
        $biodatas = DB::table('biodatas')->orderBy('created_at', 'desc')->get();
        $pekerjaanList = DB::table('biodatas')->select('pekerjaan')->distinct()->get();
        return view('admin.biodata_query.index', compact('biodatas', 'pekerjaanList'));
    }

    public function create()
    {
        return view('admin.biodata_query.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'email'      => 'required|email|unique:biodatas,email',
            'telepon'    => 'nullable|string|max:20',
            'pekerjaan'  => 'required|string|max:255',
            'perusahaan' => 'nullable|string|max:255',
            'deskripsi'  => 'nullable|string',
        ]);

        DB::table('biodatas')->insert([
            'nama'       => $request->nama,
            'email'      => $request->email,
            'telepon'    => $request->telepon,
            'pekerjaan'  => $request->pekerjaan,
            'perusahaan' => $request->perusahaan,
            'deskripsi'  => $request->deskripsi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('biodata.query.index')->with('success', 'Biodata berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $biodata = DB::table('biodatas')->where('id', $id)->first();
        return view('admin.biodata_query.edit', compact('biodata'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'email'      => 'required|email|unique:biodatas,email,' . $id,
            'telepon'    => 'nullable|string|max:20',
            'pekerjaan'  => 'required|string|max:255',
            'perusahaan' => 'nullable|string|max:255',
            'deskripsi'  => 'nullable|string',
        ]);

        DB::table('biodatas')->where('id', $id)->update([
            'nama'       => $request->nama,
            'email'      => $request->email,
            'telepon'    => $request->telepon,
            'pekerjaan'  => $request->pekerjaan,
            'perusahaan' => $request->perusahaan,
            'deskripsi'  => $request->deskripsi,
            'updated_at' => now(),
        ]);

        return redirect()->route('biodata.query.index')->with('success', 'Biodata berhasil diupdate!');
    }

    public function destroy($id)
    {
        DB::table('biodatas')->where('id', $id)->delete();
        return redirect()->route('biodata.query.index')->with('success', 'Biodata berhasil dihapus!');
    }

    public function filter(Request $request)
{
    $pekerjaan = $request->pekerjaan;

    $biodatas = DB::table('biodatas')
        ->when($pekerjaan, function ($query) use ($pekerjaan) {
            $query->where('pekerjaan', 'like', '%' . $pekerjaan . '%');
        })
        ->orderBy('created_at', 'desc')
        ->get();

    $pekerjaanList = DB::table('biodatas')->select('pekerjaan')->distinct()->get();

    return view('admin.biodata_query.index', compact('biodatas', 'pekerjaanList', 'pekerjaan'));
}
}