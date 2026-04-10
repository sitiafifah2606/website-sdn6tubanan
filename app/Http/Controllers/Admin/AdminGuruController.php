<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGuruController extends Controller
{
    /**
     * TAMPILKAN DAFTAR GURU
     */
    public function index()
    {
        $guru = Guru::paginate(10);
        return view('admin.guru.index', compact('guru'));
    }

    /**
     * TAMPILKAN FORM TAMBAH GURU
     */
    public function create()
    {
        return view('admin.guru.create');
    }

    /**
     * TAMPAH GURU BARU
     */
    public function store(Request $request)
    {
        $rules = [
            'nama'           => 'required|string|max:255',
            'jabatan'        => 'required|string',
            'mata_pelajaran' => 'nullable|string',
            'pendidikan'     => 'required|string',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ];

        if ($request->nip === '-') {
            $rules['nip'] = 'required|string';
        } else {
            $rules['nip'] = 'required|unique:guru,nip';
        }

        $request->validate($rules);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file     = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/guru', $filename);
            $data['foto'] = $filename;
        }

        Guru::create($data);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan');
    }

    /**
     * TAMPILKAN FORM EDIT GURU
     */
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * UPDATE GURU
     */
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $rules = [
            'nama'           => 'required|string|max:255',
            'jabatan'        => 'required|string',
            'mata_pelajaran' => 'nullable|string',
            'pendidikan'     => 'required|string',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ];

        if ($request->nip === '-') {
            $rules['nip'] = 'required|string';
        } else {
            $rules['nip'] = 'required|unique:guru,nip,' . $id;
        }

        $request->validate($rules);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($guru->foto && Storage::exists('public/guru/' . $guru->foto)) {
                Storage::delete('public/guru/' . $guru->foto);
            }

            $file     = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/guru', $filename);
            $data['foto'] = $filename;
        }

        $guru->update($data);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui');
    }

    /**
     * HAPUS GURU
     */
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        if ($guru->foto && Storage::exists('public/guru/' . $guru->foto)) {
            Storage::delete('public/guru/' . $guru->foto);
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus');
    }
}