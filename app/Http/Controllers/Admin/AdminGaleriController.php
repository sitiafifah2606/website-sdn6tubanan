<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGaleriController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $galeri = Galeri::latest()->paginate(12);
        return view('admin.galeri.index', compact('galeri'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('admin.galeri.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        // VALIDASI (cara Laravel yang benar)
        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'nullable|string|max:255',
            'foto'      => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'deskripsi' => 'nullable|string',
            'tanggal'   => 'nullable|date',
        ]);

        $data = $request->except('foto');

        // UPLOAD FOTO
        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            // nama unik supaya tidak bentrok
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

            // simpan ke storage/app/public/galeri
            $file->storeAs('galeri', $filename, 'public');

            $data['foto'] = $filename;
        }

        Galeri::create($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'nullable|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'deskripsi' => 'nullable|string',
            'tanggal'   => 'nullable|date',
        ]);

        $data = $request->except('foto');

        // jika upload foto baru
        if ($request->hasFile('foto')) {

            // hapus foto lama jika ada
            if ($galeri->foto && Storage::disk('public')->exists('galeri/'.$galeri->foto)) {
                Storage::disk('public')->delete('galeri/'.$galeri->foto);
            }

            $file = $request->file('foto');

            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

            $file->storeAs('galeri', $filename, 'public');

            $data['foto'] = $filename;
        }

        $galeri->update($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        // hapus file foto
        if ($galeri->foto && Storage::disk('public')->exists('galeri/'.$galeri->foto)) {
            Storage::disk('public')->delete('galeri/'.$galeri->foto);
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus');
    }
}