<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // ← sudah benar
use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\Galeri;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'guru' => Guru::count(),
            'prestasi' => Prestasi::count(),
            'galeri' => Galeri::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}