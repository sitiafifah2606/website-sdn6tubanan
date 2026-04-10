<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = [
        'nama_sekolah' => 'SD Negeri 6 Tubanan',
        'visi' => 'Terwujudnya generasi yang berkarakter, unggul dalma imtaq, iptek, berprestasi dan berwawasan global.',
        'misi'=> [
                'Membudayakan nilai keagamaan dan beribadah sesuai dengan agama dan kepercayaan masing-masing.',
                'Mewujudkan peserta didik yang berperilaku ramah dan berkarakter baik.',
                'Mewujudkan pembelajaran yang berbasis digital dan kontekstual.',
                'Mewujudkan pengembangan kreativitas peserta didik melalui ekstrakulikuler.',
                'Mewujudkan prestasi peserta didik sesuai potensi yang dimiliki, baik secara akademik maupun non akademik.',
                'Mewujudkan nilai-nilai cinta lingkungan hidup.',
                'Membudayakan perilaku melestarikan lingkungan hidup.',
            ],
        'npsn' => '20318518',
        'alamat' => 'RT02 RW02, Dukuh Timbul, Desa tubanan, kecamatan kembang, Kabupaten Jepara',
        'email' => 'sdn6tubanan@gmail.com',
        'telepon' => '-',
        'kepala_sekolah' => 'YAYUK WIDAYATI, S.Pd.SD',
        'welcome_greeting' => 'Assalamualaikum Wr. Wb.',
        'welcome_message' => 'Puji syukur kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Sebagai Kepala Sekolah SD Negeri 6 Tubanan, saya mengajak seluruh warga sekolah untuk bersama-sama membangun sekolah yang unggul dalam prestasi dan berakhlak mulia. Mari kita wujudkan visi dan misi sekolah dengan penuh dedikasi dan kerja keras.',
        'welcome_closing' => 'Wassalamualaikum Wr. Wb.'
        ];
        
        return view('frontend.profile', compact('profile'));
    }
}
