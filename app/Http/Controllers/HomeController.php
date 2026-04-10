<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\Galeri;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::active()->get();

        $guru     = Guru::latest()->take(4)->get();
        $prestasi = Prestasi::latest()->take(6)->get();
        $galeri   = Galeri::latest()->take(6)->get();

        // Data sambutan kepala sekolah
        $principal = [
            'nama'    => 'YAYUK WIDAYATI, S.Pd.SD', // ganti dengan nama kepala sekolah
            'jabatan' => 'Kepala Sekolah',
            'salam'   => 'Assalamualaikum Wr. Wb.',
            'pesan'   => 'Puji syukur kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Sebagai Kepala Sekolah SD Negeri 6 Tubanan, saya mengajak seluruh warga sekolah untuk bersama-sama membangun sekolah yang unggul dalam prestasi dan berakhlak mulia. Mari kita wujudkan visi dan misi sekolah dengan penuh dedikasi dan kerja keras.',
            'penutup' => 'Wassalamualaikum Wr. Wb.',
            'foto'    => 'images/buyayuk3.png',
        ];

        return view('frontend.home', compact('sliders', 'guru', 'prestasi', 'galeri', 'principal'));
    }
}