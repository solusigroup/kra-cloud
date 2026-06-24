<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Kuesioner::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('semester', 'like', "%{$search}%")
                  ->orWhere('jenis_kelamin', 'like', "%{$search}%")
                  ->orWhere('frekuensi_cloud', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $kuesioners = $query->get();
        $semester_list = Kuesioner::distinct()->whereNotNull('semester')->pluck('semester');

        return view('admin.dashboard', compact('kuesioners', 'semester_list'));
    }

    public function show($id)
    {
        $kuesioner = Kuesioner::with('user')->findOrFail($id);
        return view('admin.show', compact('kuesioner'));
    }

    public function export()
    {
        $kuesioners = Kuesioner::with('user')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="hasil_kuesioner_cloud_accounting_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function () use ($kuesioners) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8 support
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header
            $headersRow = [
                'ID', 'Email Akun', 'Nama',
                'Jenis Kelamin', 'Semester', 'Mahasiswa Akuntansi',
                'Pernah Belajar Manual', 'Pernah Pakai Cloud', 'Aplikasi Cloud yang Pernah Digunakan', 'Frekuensi Cloud'
            ];
            
            for ($i = 1; $i <= 8; $i++) $headersRow[] = "C.$i";
            for ($i = 1; $i <= 8; $i++) $headersRow[] = "D.$i";
            for ($i = 1; $i <= 8; $i++) $headersRow[] = "E.$i";
            for ($i = 1; $i <= 9; $i++) $headersRow[] = "F.$i";
            for ($i = 1; $i <= 8; $i++) $headersRow[] = "G.$i";
            for ($i = 1; $i <= 9; $i++) $headersRow[] = "H.$i";
            for ($i = 1; $i <= 5; $i++) $headersRow[] = "I.$i";

            $headersRow[] = 'Metode Pembelajaran (J.63)';
            $headersRow[] = 'Kendala Utama (J.64)';
            $headersRow[] = 'Dukungan Dibutuhkan (J.65)';
            $headersRow[] = 'Total Skor';
            $headersRow[] = 'Tanggal Submit';

            fputcsv($file, $headersRow);

            foreach ($kuesioners as $k) {
                $aplikasi = is_array($k->aplikasi_cloud_used) 
                    ? implode('; ', $k->aplikasi_cloud_used) 
                    : ($k->aplikasi_cloud_used ?? '-');

                $row = [
                    $k->id,
                    $k->user->email ?? '-',
                    $k->user->name ?? '-',
                    $k->jenis_kelamin,
                    $k->semester,
                    $k->mahasiswa_akuntansi,
                    $k->pernah_belajar_manual,
                    $k->pernah_pakai_cloud,
                    $aplikasi,
                    $k->frekuensi_cloud,
                ];

                for ($i = 1; $i <= 8; $i++) $row[] = $k->{"c_$i"};
                for ($i = 1; $i <= 8; $i++) $row[] = $k->{"d_$i"};
                for ($i = 1; $i <= 8; $i++) $row[] = $k->{"e_$i"};
                for ($i = 1; $i <= 9; $i++) $row[] = $k->{"f_$i"};
                for ($i = 1; $i <= 8; $i++) $row[] = $k->{"g_$i"};
                for ($i = 1; $i <= 9; $i++) $row[] = $k->{"h_$i"};
                for ($i = 1; $i <= 5; $i++) $row[] = $k->{"i_$i"};

                $row[] = $k->penutup_metode;
                $row[] = $k->penutup_kendala;
                $row[] = $k->penutup_dukungan;
                $row[] = $k->score;
                $row[] = $k->created_at->format('Y-m-d H:i:s');

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki kewenangan untuk menghapus data.');
        }

        $kuesioner = Kuesioner::findOrFail($id);
        $kuesioner->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data kuesioner berhasil dihapus.');
    }

    public function analysis(Request $request)
    {
        $kuesioners = Kuesioner::with('user')->get();
        $totalRespondents = $kuesioners->count();

        // 1. Demographics Section B
        $genderCounts = ['Laki-laki' => 0, 'Perempuan' => 0];
        $semesterCounts = [
            'Semester 1 sampai 2' => 0, 
            'Semester 3 sampai 4' => 0, 
            'Semester 5 sampai 6' => 0, 
            'Semester 7 ke atas' => 0
        ];
        $mahasiswaCounts = ['Ya' => 0, 'Tidak' => 0];
        $belajarManualCounts = ['Ya' => 0, 'Tidak' => 0];
        $pakaiCloudCounts = ['Ya' => 0, 'Tidak' => 0];
        
        $appFrequencies = [
            'Accurate Online' => 0,
            'Jurnal by Mekari' => 0,
            'Zahir Online' => 0,
            'MYOB berbasis online' => 0,
            'Aplikasi lain' => 0,
            'Belum pernah menggunakan' => 0,
        ];
        
        $frekuensiCloudCounts = [
            'Sangat sering' => 0,
            'Sering' => 0,
            'Kadang-kadang' => 0,
            'Jarang' => 0,
            'Tidak pernah' => 0,
        ];

        // Demographics Section J
        $metodeCounts = [
            'Praktikum langsung di laboratorium komputer' => 0,
            'Penjelasan teori terlebih dahulu' => 0,
            'Kombinasi teori dan praktik' => 0,
            'Tugas kelompok berbasis aplikasi' => 0,
            'Video tutorial mandiri' => 0,
        ];

        $kendalaCounts = [
            'Kurang memahami fitur aplikasi' => 0,
            'Jaringan internet tidak stabil' => 0,
            'Takut salah input data' => 0,
            'Kurang terbiasa dengan sistem digital' => 0,
            'Khawatir terhadap keamanan data' => 0,
            'Tidak ada kendala' => 0,
        ];

        $dukunganCounts = [
            'Bimbingan langsung dari dosen' => 0,
            'Modul atau panduan tertulis' => 0,
            'Video tutorial' => 0,
            'Latihan praktikum rutin' => 0,
            'Simulasi kasus seperti dunia kerja' => 0,
        ];

        foreach ($kuesioners as $k) {
            if (isset($genderCounts[$k->jenis_kelamin])) $genderCounts[$k->jenis_kelamin]++;
            if (isset($semesterCounts[$k->semester])) $semesterCounts[$k->semester]++;
            if (isset($mahasiswaCounts[$k->mahasiswa_akuntansi])) $mahasiswaCounts[$k->mahasiswa_akuntansi]++;
            if (isset($belajarManualCounts[$k->pernah_belajar_manual])) $belajarManualCounts[$k->pernah_belajar_manual]++;
            if (isset($pakaiCloudCounts[$k->pernah_pakai_cloud])) $pakaiCloudCounts[$k->pernah_pakai_cloud]++;
            if (isset($frekuensiCloudCounts[$k->frekuensi_cloud])) $frekuensiCloudCounts[$k->frekuensi_cloud]++;
            
            if (is_array($k->aplikasi_cloud_used)) {
                foreach ($k->aplikasi_cloud_used as $app) {
                    if (isset($appFrequencies[$app])) $appFrequencies[$app]++;
                }
            }

            if (isset($metodeCounts[$k->penutup_metode])) $metodeCounts[$k->penutup_metode]++;
            if (isset($kendalaCounts[$k->penutup_kendala])) $kendalaCounts[$k->penutup_kendala]++;
            if (isset($dukunganCounts[$k->penutup_dukungan])) $dukunganCounts[$k->penutup_dukungan]++;
        }

        // Likert Questions List (55 items)
        $likertFields = [];
        for ($i = 1; $i <= 8; $i++) $likertFields[] = "c_$i";
        for ($i = 1; $i <= 8; $i++) $likertFields[] = "d_$i";
        for ($i = 1; $i <= 8; $i++) $likertFields[] = "e_$i";
        for ($i = 1; $i <= 9; $i++) $likertFields[] = "f_$i";
        for ($i = 1; $i <= 8; $i++) $likertFields[] = "g_$i";
        for ($i = 1; $i <= 9; $i++) $likertFields[] = "h_$i";
        for ($i = 1; $i <= 5; $i++) $likertFields[] = "i_$i";

        // 2. Cronbach's Alpha
        $cronbachAlpha = null;
        if ($totalRespondents > 1) {
            $totalScores = [];
            $itemResponses = [];
            foreach ($likertFields as $f) {
                $itemResponses[$f] = [];
            }
            foreach ($kuesioners as $k) {
                $total = 0;
                foreach ($likertFields as $f) {
                    $val = (int) $k->$f;
                    $total += $val;
                    $itemResponses[$f][] = $val;
                }
                $totalScores[] = $total;
            }
            $sumItemVariances = 0.0;
            foreach ($likertFields as $f) {
                $sumItemVariances += $this->variance($itemResponses[$f]);
            }
            $totalScoreVariance = $this->variance($totalScores);
            if ($totalScoreVariance > 0) {
                $K = count($likertFields);
                $cronbachAlpha = ($K / ($K - 1)) * (1 - ($sumItemVariances / $totalScoreVariance));
            }
        }

        // 3. Dimension-level stats
        $dimensions = [
            'C' => ['title' => 'Pengalaman Pencatatan Manual & Cloud', 'fields' => ['c_1','c_2','c_3','c_4','c_5','c_6','c_7','c_8'], 'max' => 40],
            'D' => ['title' => 'Dampak terhadap Pola Belajar', 'fields' => ['d_1','d_2','d_3','d_4','d_5','d_6','d_7','d_8'], 'max' => 40],
            'E' => ['title' => 'Pemahaman terhadap Siklus Akuntansi', 'fields' => ['e_1','e_2','e_3','e_4','e_5','e_6','e_7','e_8'], 'max' => 40],
            'F' => ['title' => 'Resistensi terhadap Cloud Accounting', 'fields' => ['f_1','f_2','f_3','f_4','f_5','f_6','f_7','f_8','f_9'], 'max' => 45],
            'G' => ['title' => 'Adaptasi terhadap Cloud Accounting', 'fields' => ['g_1','g_2','g_3','g_4','g_5','g_6','g_7','g_8'], 'max' => 40],
            'H' => ['title' => 'Persepsi terhadap Fleksibilitas Cloud', 'fields' => ['h_1','h_2','h_3','h_4','h_5','h_6','h_7','h_8','h_9'], 'max' => 45],
            'I' => ['title' => 'Kesimpulan Persepsi Responden', 'fields' => ['i_1','i_2','i_3','i_4','i_5'], 'max' => 25],
        ];

        $dimensionStats = [];
        foreach ($dimensions as $key => $dim) {
            $sums = [];
            $allScoresCount = 0;
            $allScoresSum = 0;
            foreach ($kuesioners as $k) {
                $sum = 0;
                foreach ($dim['fields'] as $f) {
                    $val = (int) $k->$f;
                    $sum += $val;
                    $allScoresSum += $val;
                    $allScoresCount++;
                }
                $sums[] = $sum;
            }

            $count = count($sums);
            $meanTotal = $count > 0 ? array_sum($sums) / $count : 0;
            $meanItem = $allScoresCount > 0 ? $allScoresSum / $allScoresCount : 0;
            $min = $count > 0 ? min($sums) : 0;
            $max = $count > 0 ? max($sums) : 0;
            $sd = $count > 1 ? sqrt($this->variance($sums)) : 0;

            // Interpretation
            $interpretation = 'Sedang';
            if ($meanItem >= 4.21) $interpretation = 'Sangat Tinggi';
            elseif ($meanItem >= 3.41) $interpretation = 'Tinggi';
            elseif ($meanItem >= 2.61) $interpretation = 'Sedang';
            elseif ($meanItem >= 1.81) $interpretation = 'Rendah';
            else $interpretation = 'Sangat Rendah';

            $dimensionStats[$key] = [
                'title' => $dim['title'],
                'mean_total' => $meanTotal,
                'mean_item' => $meanItem,
                'min' => $min,
                'max' => $max,
                'sd' => $sd,
                'interpretation' => $interpretation,
            ];
        }

        // 4. Item-level stats
        $itemStats = [];
        foreach ($likertFields as $f) {
            $freq = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
            $sum = 0;
            foreach ($kuesioners as $k) {
                $val = (int) $k->$f;
                if (isset($freq[$val])) {
                    $freq[$val]++;
                }
                $sum += $val;
            }
            $mean = $totalRespondents > 0 ? $sum / $totalRespondents : 0;
            $itemStats[$f] = [
                'mean' => $mean,
                'freq' => $freq,
            ];
        }

        // 5. Cross Tabulation by Semester
        $semesters = [
            'Semester 1 sampai 2', 
            'Semester 3 sampai 4', 
            'Semester 5 sampai 6', 
            'Semester 7 ke atas'
        ];
        $crossSemester = [];
        foreach ($dimensions as $key => $dim) {
            $crossSemester[$key] = [
                'title' => $dim['title'],
            ];
            foreach ($semesters as $sem) {
                $semKuesioners = $kuesioners->where('semester', $sem);
                $totalSum = 0;
                $totalCount = 0;
                foreach ($semKuesioners as $k) {
                    foreach ($dim['fields'] as $f) {
                        $totalSum += (int) $k->$f;
                        $totalCount++;
                    }
                }
                $crossSemester[$key][$sem] = $totalCount > 0 ? $totalSum / $totalCount : 0.0;
            }
        }

        // 6. Cross Tabulation by Pernah Belajar Manual
        $groups = ['Ya', 'Tidak'];
        $crossBelajar = [];
        foreach ($dimensions as $key => $dim) {
            $crossBelajar[$key] = [
                'title' => $dim['title'],
            ];
            foreach ($groups as $g) {
                $groupKuesioners = $kuesioners->where('pernah_belajar_manual', $g);
                $totalSum = 0;
                $totalCount = 0;
                foreach ($groupKuesioners as $k) {
                    foreach ($dim['fields'] as $f) {
                        $totalSum += (int) $k->$f;
                        $totalCount++;
                    }
                }
                $crossBelajar[$key][$g] = $totalCount > 0 ? $totalSum / $totalCount : 0.0;
            }
        }

        return view('admin.analysis', compact(
            'totalRespondents',
            'genderCounts',
            'semesterCounts',
            'mahasiswaCounts',
            'belajarManualCounts',
            'pakaiCloudCounts',
            'appFrequencies',
            'frekuensiCloudCounts',
            
            'metodeCounts',
            'kendalaCounts',
            'dukunganCounts',

            'cronbachAlpha',
            'dimensionStats',
            'itemStats',
            'crossSemester',
            'crossBelajar'
        ));
    }

    private function variance(array $values)
    {
        $n = count($values);
        if ($n === 0) return 0.0;
        $mean = array_sum($values) / $n;
        $sumSqDiff = 0.0;
        foreach ($values as $val) {
            $sumSqDiff += pow($val - $mean, 2);
        }
        return $sumSqDiff / $n;
    }
}
