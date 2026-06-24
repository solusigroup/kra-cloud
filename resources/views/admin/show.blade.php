<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Responden — Cloud Accounting Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0284c7;
            --primary-hover: #0369a1;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #0f172a;
            --text-light: #475569;
            --border: #e2e8f0;
            --radius: 12px;
            --shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,.07), 0 2px 4px -2px rgba(0,0,0,.05);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* ── Navbar ── */
        .navbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -0.3px;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .navbar-user {
            font-size: .875rem;
            color: var(--text-light);
        }
        .navbar-user strong {
            color: var(--text);
            font-weight: 600;
        }
        .nav-link {
            font-size: .875rem;
            font-weight: 600;
            color: var(--text-light);
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all .2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary);
            background: rgba(2,132,199,.06);
        }
        .btn-logout {
            background: none;
            border: 1px solid var(--border);
            font-family: inherit;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-light);
            padding: 6px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-logout:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #ef4444;
        }

        /* ── Layout ── */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 32px 24px 64px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-light);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 600;
            margin-bottom: 20px;
            transition: color .2s;
        }
        .btn-back:hover { color: var(--primary); }

        /* ── Cards ── */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 28px;
            margin-bottom: 24px;
        }
        .card-title {
            font-size: 1.1rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.3px;
        }
        .card-title .icon {
            width: 28px;
            height: 28px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: .78rem;
        }

        /* ── Identity Grid ── */
        .identity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 24px;
        }
        .identity-item {
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 10px;
        }
        .identity-item:last-child, .identity-item:nth-last-child(2) { border-bottom: none; }
        .identity-label { font-size: .78rem; color: var(--text-light); margin-bottom: 2px; }
        .identity-value { font-size: .92rem; font-weight: 600; color: var(--text); }

        /* ── Question List ── */
        .q-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .q-item:last-child { border-bottom: none; }
        .q-text { font-size: .9rem; color: var(--text); }
        .q-score {
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            background: var(--primary); color: #fff;
            font-weight: 700; font-size: .88rem;
            border-radius: 50%; flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(2,132,199,.25);
        }

        /* ── Dimension Header ── */
        .dim-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            border-bottom: 2px solid var(--border);
            padding-bottom: 8px;
        }
        .dim-title { font-size: 1rem; font-weight: 800; color: var(--text); }
        .dim-score {
            background: var(--primary-light); color: var(--primary);
            font-weight: 700; font-size: .8rem;
            padding: 4px 12px; border-radius: 20px;
        }

        /* ── Grand Total ── */
        .grand-total {
            background: linear-gradient(135deg, var(--primary), #0d9488);
            color: #fff; border-radius: var(--radius);
            padding: 28px 32px; text-align: center;
            box-shadow: var(--shadow-md);
            animation: fadeUp .4s ease;
        }
        .grand-total-label { font-size: .9rem; font-weight: 400; opacity: .85; margin-bottom: 4px; }
        .grand-total-value { font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; }

        @keyframes fadeUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }

        @media (max-width: 768px) {
            .navbar { padding: 0 16px; }
            .container { padding: 20px 16px 48px; }
            .card { padding: 20px; }
            .identity-grid { grid-template-columns: 1fr; }
            .navbar-user { display: none; }
        }
    </style>
</head>
<body>
    {{-- ── Navbar ── --}}
    <nav class="navbar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">✦ Adaptasi Cloud Admin</a>
        <div class="navbar-right">
            <span class="navbar-user">
                <strong>{{ Auth::user()->name }}</strong> &middot; {{ Auth::user()->role ?? 'admin' }}
            </span>
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('admin.analysis') }}" class="nav-link">Analisis Data</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        {{-- ── Back ── --}}
        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali ke Dashboard
        </a>

        {{-- ── Identity Card ── --}}
        <div class="card">
            <div class="card-title">
                <span class="icon">ID</span>
                Identitas Responden
            </div>
            <div class="identity-grid">
                <div class="identity-item">
                    <div class="identity-label">Nama Lengkap</div>
                    <div class="identity-value">{{ $kuesioner->user->name }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Email</div>
                    <div class="identity-value">{{ $kuesioner->user->email }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Semester</div>
                    <div class="identity-value">{{ $kuesioner->semester }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Jenis Kelamin</div>
                    <div class="identity-value">{{ $kuesioner->jenis_kelamin }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Mahasiswa Akuntansi?</div>
                    <div class="identity-value">{{ $kuesioner->mahasiswa_akuntansi }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Pernah Belajar Akuntansi Manual?</div>
                    <div class="identity-value">{{ $kuesioner->pernah_belajar_manual }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Pernah Pakai Cloud Accounting?</div>
                    <div class="identity-value">{{ $kuesioner->pernah_pakai_cloud }}</div>
                </div>
                <div class="identity-item">
                    <div class="identity-label">Frekuensi Menggunakan Cloud</div>
                    <div class="identity-value">{{ $kuesioner->frekuensi_cloud }}</div>
                </div>
                <div class="identity-item" style="grid-column: 1 / -1;">
                    <div class="identity-label">Aplikasi Cloud yang Pernah Digunakan</div>
                    <div class="identity-value">
                        @php
                            $apps = $kuesioner->aplikasi_cloud_used;
                            if (is_string($apps)) {
                                $decoded = json_decode($apps, true);
                                $apps = is_array($decoded) ? $decoded : [$apps];
                            }
                        @endphp
                        {{ is_array($apps) ? implode(', ', $apps) : $apps }}
                    </div>
                </div>
                <div class="identity-item" style="grid-column: 1 / -1;">
                    <div class="identity-label">Waktu Pengisian</div>
                    <div class="identity-value">{{ $kuesioner->created_at->format('d/m/Y H:i:s') }}</div>
                </div>
            </div>
        </div>

        {{-- ── Dimensions ── --}}
        @php
            $dimensions = [
                [
                    'key' => 'C',
                    'title' => 'Bagian C — Pengalaman terhadap Pencatatan Manual & Cloud',
                    'fields' => ['c_1','c_2','c_3','c_4','c_5','c_6','c_7','c_8'],
                    'max' => 40,
                    'questions' => [
                        'Saya memahami alur pencatatan transaksi secara manual.',
                        'Saya merasa pencatatan manual membantu saya memahami dasar siklus akuntansi.',
                        'Saya merasa pencatatan manual membutuhkan waktu yang lebih lama dibandingkan cloud accounting.',
                        'Saya merasa pencatatan manual lebih mudah dipahami pada tahap awal belajar akuntansi.',
                        'Saya merasa cloud accounting lebih praktis dibandingkan pencatatan manual.',
                        'Saya merasa cloud accounting membantu mempercepat proses pencatatan transaksi.',
                        'Saya merasa cloud accounting membantu mengurangi kesalahan perhitungan.',
                        'Saya merasa penggunaan cloud accounting sesuai dengan kebutuhan dunia kerja saat ini.',
                    ]
                ],
                [
                    'key' => 'D',
                    'title' => 'Bagian D — Dampak terhadap Pola Belajar Mahasiswa',
                    'fields' => ['d_1','d_2','d_3','d_4','d_5','d_6','d_7','d_8'],
                    'max' => 40,
                    'questions' => [
                        'Penggunaan cloud accounting membuat saya belajar akuntansi dengan cara yang lebih praktis.',
                        'Penggunaan cloud accounting membuat saya lebih tertarik mempelajari akuntansi digital.',
                        'Penggunaan cloud accounting mendorong saya untuk lebih aktif mencari informasi tentang aplikasi akuntansi.',
                        'Penggunaan cloud accounting membuat proses belajar akuntansi menjadi lebih efisien.',
                        'Penggunaan cloud accounting membuat saya lebih mudah mengerjakan tugas akuntansi.',
                        'Penggunaan cloud accounting membuat saya lebih bergantung pada sistem otomatis.',
                        'Penggunaan cloud accounting membuat saya kurang teliti dalam memahami proses pencatatan secara manual.',
                        'Saya tetap perlu memahami pencatatan manual meskipun sudah menggunakan cloud accounting.',
                    ]
                ],
                [
                    'key' => 'E',
                    'title' => 'Bagian E — Pemahaman terhadap Siklus Akuntansi',
                    'fields' => ['e_1','e_2','e_3','e_4','e_5','e_6','e_7','e_8'],
                    'max' => 40,
                    'questions' => [
                        'Cloud accounting membantu saya memahami tahapan siklus akuntansi.',
                        'Cloud accounting membantu saya memahami proses input transaksi.',
                        'Cloud accounting membantu saya memahami proses penyusunan jurnal.',
                        'Cloud accounting membantu saya memahami proses posting ke buku besar.',
                        'Cloud accounting membantu saya memahami proses penyusunan laporan keuangan.',
                        'Saya dapat menghubungkan konsep akuntansi manual dengan penggunaan cloud accounting.',
                        'Saya merasa pemahaman siklus akuntansi tetap penting sebelum menggunakan aplikasi cloud accounting.',
                        'Saya merasa cloud accounting lebih cocok digunakan setelah mahasiswa memahami dasar akuntansi manual.',
                    ]
                ],
                [
                    'key' => 'F',
                    'title' => 'Bagian F — Resistensi terhadap Penggunaan Cloud Accounting',
                    'fields' => ['f_1','f_2','f_3','f_4','f_5','f_6','f_7','f_8','f_9'],
                    'max' => 45,
                    'questions' => [
                        'Saya merasa cemas ketika pertama kali menggunakan cloud accounting.',
                        'Saya merasa cloud accounting sulit dipahami pada awal penggunaan.',
                        'Saya merasa lebih nyaman menggunakan pencatatan manual dibandingkan cloud accounting.',
                        'Saya khawatir melakukan kesalahan saat menggunakan cloud accounting.',
                        'Saya khawatir data yang disimpan dalam sistem cloud tidak aman.',
                        'Saya merasa keterampilan digital saya masih kurang untuk menggunakan cloud accounting.',
                        'Saya membutuhkan waktu untuk menyesuaikan diri dengan penggunaan cloud accounting.',
                        'Saya merasa perubahan dari pencatatan manual ke cloud accounting cukup membingungkan.',
                        'Saya merasa penggunaan cloud accounting menambah beban belajar.',
                    ]
                ],
                [
                    'key' => 'G',
                    'title' => 'Bagian G — Adaptasi terhadap Penggunaan Cloud Accounting',
                    'fields' => ['g_1','g_2','g_3','g_4','g_5','g_6','g_7','g_8'],
                    'max' => 40,
                    'questions' => [
                        'Saya bersedia mempelajari cloud accounting secara lebih mendalam.',
                        'Saya berusaha memahami fitur-fitur cloud accounting yang digunakan dalam pembelajaran.',
                        'Saya merasa semakin terbiasa menggunakan cloud accounting setelah beberapa kali latihan.',
                        'Saya merasa pendampingan dosen membantu proses adaptasi penggunaan cloud accounting.',
                        'Saya merasa latihan praktikum membantu saya memahami cloud accounting.',
                        'Saya merasa pengalaman menggunakan cloud accounting meningkatkan kesiapan saya menghadapi dunia kerja.',
                        'Saya merasa penguasaan cloud accounting penting bagi mahasiswa akuntansi.',
                        'Saya merasa cloud accounting dapat menjadi bekal kompetensi digital di bidang akuntansi.',
                    ]
                ],
                [
                    'key' => 'H',
                    'title' => 'Bagian H — Persepsi terhadap Fleksibilitas Cloud Accounting',
                    'fields' => ['h_1','h_2','h_3','h_4','h_5','h_6','h_7','h_8','h_9'],
                    'max' => 45,
                    'questions' => [
                        'Saya merasa cloud accounting memudahkan akses data akuntansi kapan saja dan di mana saja.',
                        'Saya merasa fleksibilitas cloud accounting membuat pengerjaan tugas menjadi lebih mudah.',
                        'Saya merasa cloud accounting membantu kerja kelompok karena data dapat diakses secara online.',
                        'Saya merasa cloud accounting membuat proses pembelajaran lebih fleksibel.',
                        'Saya merasa fleksibilitas cloud accounting dapat menimbulkan tuntutan untuk selalu siap mengerjakan tugas.',
                        'Saya merasa akses cloud accounting kapan saja dapat mengganggu batas waktu belajar dan istirahat.',
                        'Saya merasa cloud accounting membuat mahasiswa lebih mudah diminta menyelesaikan pekerjaan di luar jam belajar.',
                        'Menurut saya, fleksibilitas cloud accounting lebih banyak memberikan manfaat daripada beban.',
                        'Menurut saya, fleksibilitas cloud accounting perlu diimbangi dengan batasan waktu penggunaan yang jelas.',
                    ]
                ],
                [
                    'key' => 'I',
                    'title' => 'Bagian I — Kesimpulan Persepsi Responden',
                    'fields' => ['i_1','i_2','i_3','i_4','i_5'],
                    'max' => 25,
                    'questions' => [
                        'Secara umum, saya menerima penggunaan cloud accounting dalam pembelajaran akuntansi.',
                        'Secara umum, saya merasa cloud accounting membantu proses belajar akuntansi.',
                        'Secara umum, saya siap beradaptasi dengan perkembangan teknologi akuntansi digital.',
                        'Menurut saya, pembelajaran akuntansi sebaiknya menggabungkan pencatatan manual dan cloud accounting.',
                        'Menurut saya, cloud accounting perlu diajarkan secara bertahap agar mahasiswa lebih mudah beradaptasi.',
                    ]
                ]
            ];
        @endphp

        @foreach($dimensions as $d)
            @php
                $dimScore = 0;
                foreach($d['fields'] as $f) {
                    $dimScore += (int) $kuesioner->$f;
                }
            @endphp
            <div class="card">
                <div class="dim-header">
                    <div class="dim-title">{{ $d['title'] }}</div>
                    <div class="dim-score">Subtotal: {{ $dimScore }} / {{ $d['max'] }}</div>
                </div>
                <div class="q-list">
                    @foreach($d['fields'] as $index => $f)
                        <div class="q-item">
                            <div class="q-text">
                                <strong>{{ $index + 1 }}.</strong> {{ $d['questions'][$index] }}
                            </div>
                            <div class="q-score">{{ $kuesioner->$f }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- ── Section J — Closing Questions ── --}}
        <div class="card">
            <div class="card-title">
                <span class="icon">J</span>
                Bagian J — Pertanyaan Penutup
            </div>
            <div class="identity-grid">
                <div class="identity-item" style="grid-column: 1 / -1;">
                    <div class="identity-label">63. Menurut Anda, metode pembelajaran yang paling sesuai untuk mempelajari cloud accounting adalah:</div>
                    <div class="identity-value">{{ $kuesioner->penutup_metode }}</div>
                </div>
                <div class="identity-item" style="grid-column: 1 / -1;">
                    <div class="identity-label">64. Kendala utama yang Anda rasakan saat menggunakan cloud accounting adalah:</div>
                    <div class="identity-value">{{ $kuesioner->penutup_kendala }}</div>
                </div>
                <div class="identity-item" style="grid-column: 1 / -1;">
                    <div class="identity-label">65. Bentuk dukungan yang paling Anda butuhkan dalam mempelajari cloud accounting adalah:</div>
                    <div class="identity-value">{{ $kuesioner->penutup_dukungan }}</div>
                </div>
            </div>
        </div>

        {{-- ── Grand Total ── --}}
        <div class="grand-total">
            <div class="grand-total-label">Total Skor Likert Responden</div>
            <div class="grand-total-value">{{ $kuesioner->score }} / 275</div>
        </div>
    </div>
</body>
</html>
