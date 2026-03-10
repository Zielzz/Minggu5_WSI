<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;

class BiodataController extends Controller
{
    public function index()
    {
        $biodatas = Biodata::with('prestasis')->orderBy('created_at', 'desc')->get();
        $pekerjaanList = Biodata::select('pekerjaan')->distinct()->get();
        return view('admin.biodata.index', compact('biodatas', 'pekerjaanList'));
    }

    public function create()
    {
        return view('admin.biodata.create');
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
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'pekerjaan.required' => 'Pekerjaan wajib diisi.',
        ]);

        Biodata::create($request->only(['nama','email','telepon','pekerjaan','perusahaan','deskripsi']));

        return redirect()->route('biodata.index')->with('success', 'Biodata berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $biodata = Biodata::with('prestasis')->findOrFail($id);
        return view('admin.biodata.edit', compact('biodata'));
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
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'pekerjaan.required' => 'Pekerjaan wajib diisi.',
        ]);

        $biodata = Biodata::findOrFail($id);
        $biodata->update($request->only(['nama','email','telepon','pekerjaan','perusahaan','deskripsi']));

        return redirect()->route('biodata.index')->with('success', 'Biodata berhasil diupdate!');
    }

    public function destroy($id)
    {
        $biodata = Biodata::findOrFail($id);
        $biodata->delete(); // Prestasi ikut terhapus karena cascade

        return redirect()->route('biodata.index')->with('success', 'Biodata berhasil dihapus!');
    }

    public function filter(Request $request)
{
    $pekerjaan = $request->pekerjaan;

    $biodatas = Biodata::with('prestasis')
        ->when($pekerjaan, function ($query) use ($pekerjaan) {
            $query->where('pekerjaan', 'like', '%' . $pekerjaan . '%');
        })
        ->orderBy('created_at', 'desc')
        ->get();

    $pekerjaanList = Biodata::select('pekerjaan')->distinct()->get();

    return view('admin.biodata.index', compact('biodatas', 'pekerjaanList', 'pekerjaan'));
}
}