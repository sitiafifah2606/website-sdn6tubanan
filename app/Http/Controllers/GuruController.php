<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::latest()->paginate(12);

        return view('frontend.guru', compact('guru'));
    }

    public function show($id)
    {
        $guru = Guru::findOrFail($id);

        return view('frontend.guru-detail', compact('guru'));
    }
}
