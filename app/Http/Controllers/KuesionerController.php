<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    /**
     * Display a listing of the resource (respondent's own results).
     */
    public function index()
    {
        $kuesioners = Kuesioner::where('user_id', auth()->id())->latest()->get();
        return view('kuesioner', compact('kuesioners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Kuesioner::where('user_id', auth()->id())->exists()) {
            return redirect()->route('kuesioner.thanks')->with('info', 'Anda sudah mengisi kuesioner.');
        }
        return view('form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Kuesioner::where('user_id', auth()->id())->exists()) {
            return redirect()->route('kuesioner.thanks')->with('error', 'Anda sudah mengisi kuesioner.');
        }

        $rules = [
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'semester' => 'required|in:Semester 1 sampai 2,Semester 3 sampai 4,Semester 5 sampai 6,Semester 7 ke atas',
            'mahasiswa_akuntansi' => 'required|in:Ya,Tidak',
            'pernah_belajar_manual' => 'required|in:Ya,Tidak',
            'pernah_pakai_cloud' => 'required|in:Ya,Tidak',
            'aplikasi_cloud_used' => 'required|array|min:1',
            'aplikasi_cloud_used.*' => 'in:Accurate Online,Jurnal by Mekari,Zahir Online,MYOB berbasis online,Aplikasi lain,Belum pernah menggunakan',
            'frekuensi_cloud' => 'required|in:Sangat sering,Sering,Kadang-kadang,Jarang,Tidak pernah',
            
            'penutup_metode' => 'required|in:Praktikum langsung di laboratorium komputer,Penjelasan teori terlebih dahulu,Kombinasi teori dan praktik,Tugas kelompok berbasis aplikasi,Video tutorial mandiri',
            'penutup_kendala' => 'required|in:Kurang memahami fitur aplikasi,Jaringan internet tidak stabil,Takut salah input data,Kurang terbiasa dengan sistem digital,Khawatir terhadap keamanan data,Tidak ada kendala',
            'penutup_dukungan' => 'required|in:Bimbingan langsung dari dosen,Modul atau panduan tertulis,Video tutorial,Latihan praktikum rutin,Simulasi kasus seperti dunia kerja',
        ];

        // Section C (8 items)
        for ($i = 1; $i <= 8; $i++) {
            $rules["c_$i"] = 'required|integer|between:1,5';
        }
        // Section D (8 items)
        for ($i = 1; $i <= 8; $i++) {
            $rules["d_$i"] = 'required|integer|between:1,5';
        }
        // Section E (8 items)
        for ($i = 1; $i <= 8; $i++) {
            $rules["e_$i"] = 'required|integer|between:1,5';
        }
        // Section F (9 items)
        for ($i = 1; $i <= 9; $i++) {
            $rules["f_$i"] = 'required|integer|between:1,5';
        }
        // Section G (8 items)
        for ($i = 1; $i <= 8; $i++) {
            $rules["g_$i"] = 'required|integer|between:1,5';
        }
        // Section H (9 items)
        for ($i = 1; $i <= 9; $i++) {
            $rules["h_$i"] = 'required|integer|between:1,5';
        }
        // Section I (5 items)
        for ($i = 1; $i <= 5; $i++) {
            $rules["i_$i"] = 'required|integer|between:1,5';
        }

        $validated = $request->validate($rules);
        $validated['user_id'] = auth()->id();

        Kuesioner::create($validated);

        return redirect()->route('kuesioner.thanks')->with('success', 'Kuesioner berhasil disimpan.');
    }

    public function thanks()
    {
        return view('thanks');
    }
}
