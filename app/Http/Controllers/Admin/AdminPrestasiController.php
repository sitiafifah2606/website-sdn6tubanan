<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminPrestasiController extends Controller
{
    /**
     * Display list of achievements
     */
    public function index()
    {
        $prestasi = Prestasi::latest()->paginate(10);
        return view('admin.prestasi.index', compact('prestasi'));
    }

    /**
     * Show form to create new prestasi
     */
    public function create()
    {
        return view('admin.prestasi.create');
    }

    /**
     * Store new prestasi
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'level' => 'required|string',
            'winner' => 'required|string|max:255',
            'achievement_date' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except('photo');

        // Upload foto jika ada
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/prestasi', $filename);
            $data['photo'] = $filename;
        }

        Prestasi::create($data);

        return redirect()->route('admin.prestasi.index')->with('success', 'Data prestasi berhasil ditambahkan');
    }

    /**
     * Show form to edit prestasi$prestasi
     */
    public function edit($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        return view('admin.prestasi.edit', compact('prestasi'));
    }

    /**
     * Update prestasi$prestasi data
     */
    public function update(Request $request, $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'level' => 'required|string',
            'winner' => 'required|string|max:255',
            'achievement_date' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except('photo');

        // Upload foto baru jika ada
        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($prestasi->photo) {
                Storage::delete('public/prestasi/' . $prestasi->photo);
            }

            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/prestasi', $filename);
            $data['photo'] = $filename;
        }

        $prestasi->update($data);

        return redirect()->route('admin.prestasi.index')->with('success', 'Data prestasi berhasil diperbarui');
    }

    /**
     * Delete prestasi
     */
    public function destroy($id)
    {
        $prestasi = Prestasi::findOrFail($id);

        // Hapus foto jika ada
        if ($prestasi->photo) {
            Storage::delete('public/prestasi/' . $prestasi->photo);
        }

        $prestasi->delete();

        return redirect()->route('admin.prestasi.index')->with('success', 'Data prestasi berhasil dihapus');
    }
}