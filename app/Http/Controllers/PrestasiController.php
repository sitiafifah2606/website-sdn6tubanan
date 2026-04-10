<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestasi::query();

        if ($request->has('category') && $request->category !='') {
            $query->where('category', $request->category);
        }

        if ($request->has('level') && $request->level != '') {
            $query->where('level', $request->level);
        }

        $prestasi = $query->latest('achievement_date')->paginate(12);

        $categories = Prestasi::select('category')->distinct()->pluck('category');
        $levels = Prestasi::select('level')->distinct()->pluck('level');

        return view('frontend.prestasi', compact('prestasi', 'categories', 'levels'));
    }
}
