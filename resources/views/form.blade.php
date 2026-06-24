<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Adaptasi Cloud Accounting</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0284c7;
            --primary-hover: #0369a1;
            --primary-light: #f0f9ff;
            --primary-glow: rgba(2, 132, 199, 0.15);
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #0f172a;
            --text-light: #475569;
            --border: #e2e8f0;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --success: #0d9488;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -.02em;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .navbar-links a,
        .navbar-links button {
            font-family: 'Outfit', sans-serif;
            font-size: .875rem;
            font-weight: 600;
            text-decoration: none;
            padding: .45rem 1rem;
            border-radius: 8px;
            transition: all .2s ease;
            cursor: pointer;
        }

        .navbar-links a {
            color: var(--text-light);
        }

        .navbar-links a:hover {
            color: var(--primary);
            background: rgba(2,132,199,.06);
        }

        .btn-logout {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-light);
        }

        .btn-logout:hover {
            border-color: var(--danger);
            color: var(--danger);
            background: var(--danger-bg);
        }

        /* ── Layout ── */
        .container {
            max-width: 820px;
            margin: 0 auto;
            padding: 2rem 1rem 4rem;
        }

        /* ── Page header ── */
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--text);
            margin-bottom: .35rem;
        }

        .page-header p {
            color: var(--text-light);
            font-size: .95rem;
            font-weight: 300;
        }

        /* ── Error box ── */
        .error-box {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            animation: fadeIn .3s ease;
        }

        .error-box h4 {
            font-size: .9rem;
            font-weight: 600;
            color: var(--danger);
            margin-bottom: .5rem;
        }

        .error-box ul {
            list-style: none;
            padding: 0;
        }

        .error-box li {
            font-size: .82rem;
            color: #b91c1c;
            margin-bottom: .25rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ── Likert Legend Box ── */
        .legend-box {
            background: var(--primary-light);
            border: 1px solid rgba(2,132,199,.15);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 2rem;
        }

        .legend-box h3 {
            font-size: .95rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: .75rem;
        }

        .legend-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: .5rem;
            text-align: center;
        }

        .legend-item {
            background: #fff;
            border: 1px solid var(--border);
            padding: .5rem .25rem;
            border-radius: 8px;
        }

        .legend-num {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--primary);
            display: block;
            margin-bottom: .1rem;
        }

        .legend-lbl {
            font-size: .7rem;
            color: var(--text-light);
            line-height: 1.2;
            display: block;
        }

        @media (max-width: 600px) {
            .legend-grid {
                grid-template-columns: 1fr;
                text-align: left;
                gap: .4rem;
            }
            .legend-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: .4rem .75rem;
            }
            .legend-num {
                margin-bottom: 0;
            }
        }

        /* ── Form Section ── */
        .section-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text);
            margin: 2rem 0 1rem;
            padding-bottom: .4rem;
            border-bottom: 2px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -.02em;
        }

        /* ── Identity Grid ── */
        .identity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 600px) {
            .identity-grid {
                grid-template-columns: 1fr;
            }
        }

        .field-group {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: .5rem;
        }

        .field-group-full {
            grid-column: 1 / -1;
        }

        .field-group label {
            font-size: .88rem;
            font-weight: 600;
            color: var(--text);
        }

        .field-group label .req {
            color: var(--danger);
        }

        .field-group select,
        .field-group input[type="text"] {
            font-family: inherit;
            font-size: .88rem;
            padding: .65rem .75rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            color: var(--text);
            background: #fff;
            transition: border-color .2s;
        }

        .field-group select:focus,
        .field-group input[type="text"]:focus {
            border-color: var(--primary);
        }

        .checkbox-options {
            display: flex;
            flex-direction: column;
            gap: .5rem;
            margin-top: .25rem;
        }

        .checkbox-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: .85rem;
            color: var(--text-light);
            cursor: pointer;
            user-select: none;
        }

        .checkbox-label input {
            margin-top: 3px;
        }

        /* ── Question card ── */
        .q-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: .85rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .q-card:hover {
            border-color: rgba(2,132,199,.25);
            box-shadow: 0 4px 12px rgba(2,132,199,.04);
        }

        .q-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .q-num {
            font-weight: 800;
            color: var(--primary);
            font-size: .95rem;
            background: var(--primary-light);
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .q-text {
            font-size: .92rem;
            font-weight: 600;
            color: var(--text);
            line-height: 1.5;
            padding-top: 2px;
        }

        .q-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            max-width: 450px;
            margin: 0 auto;
        }

        .radio-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .3rem;
            padding: .5rem .75rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            transition: all .2s ease;
            user-select: none;
            min-width: 54px;
            text-align: center;
        }

        .radio-label:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        .radio-label input[type="radio"] {
            display: none;
        }

        .radio-val {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-light);
        }

        .radio-lbl-desc {
            font-size: .65rem;
            color: var(--text-light);
            font-weight: 300;
        }

        .radio-label:has(input:checked) {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(2,132,199,.25);
        }

        .radio-label:has(input:checked) .radio-val,
        .radio-label:has(input:checked) .radio-lbl-desc {
            color: #fff;
        }

        @media (max-width: 500px) {
            .q-options {
                gap: .3rem;
            }
            .radio-label {
                min-width: 44px;
                padding: .4rem .5rem;
            }
            .radio-val {
                font-size: 1rem;
            }
            .radio-lbl-desc {
                display: none;
            }
        }

        /* ── Submit ── */
        .submit-wrap {
            text-align: center;
            margin-top: 3rem;
        }

        .btn-submit {
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            padding: .95rem 3rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all .25s ease;
            box-shadow: 0 4px 14px rgba(2,132,199,.3);
            letter-spacing: -.01em;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            box-shadow: 0 6px 20px rgba(2,132,199,.4);
            transform: translateY(-2px);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* ── Animations ── */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Footer ── */
        .form-footer {
            text-align: center;
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            font-size: .8rem;
            color: var(--text-light);
            font-weight: 300;
        }
    </style>
</head>
<body>

    {{-- ── Navbar ── --}}
    <nav class="navbar">
        <a href="{{ route('landing') }}" class="navbar-brand">Cloud Accounting Research</a>
        <div class="navbar-links">
            @if(auth()->user() && auth()->user()->role === 'superadmin')
                <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">

        {{-- ── Page Header ── --}}
        <div class="page-header">
            <h1>Kuesioner Penelitian</h1>
            <p>Silakan isi seluruh pertanyaan berikut dengan jujur sesuai kondisi dan pendapat Anda.</p>
        </div>

        {{-- ── Validation Errors ── --}}
        @if($errors->any())
            <div class="error-box">
                <h4>⚠️ Terdapat kesalahan pada pengisian kuesioner. Silakan periksa kembali jawaban Anda:</h4>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ── Legend Box ── --}}
        <div class="legend-box">
            <h3>Pilihan Skala Likert:</h3>
            <div class="legend-grid">
                <div class="legend-item">
                    <span class="legend-num">1</span>
                    <span class="legend-lbl">Sangat Tidak Setuju</span>
                </div>
                <div class="legend-item">
                    <span class="legend-num">2</span>
                    <span class="legend-lbl">Tidak Setuju</span>
                </div>
                <div class="legend-item">
                    <span class="legend-num">3</span>
                    <span class="legend-lbl">Netral</span>
                </div>
                <div class="legend-item">
                    <span class="legend-num">4</span>
                    <span class="legend-lbl">Setuju</span>
                </div>
                <div class="legend-item">
                    <span class="legend-num">5</span>
                    <span class="legend-lbl">Sangat Setuju</span>
                </div>
            </div>
        </div>

        <form action="{{ route('kuesioner.store') }}" method="POST">
            @csrf

            {{-- ══════════════════════════════════════════════
                 SECTION B — Identitas Responden
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian B — Identitas Responden</h2>

            <div class="identity-grid">
                {{-- 1. Jenis Kelamin --}}
                <div class="field-group">
                    <label>1. Jenis kelamin <span class="req">*</span></label>
                    <select name="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                {{-- 2. Semester --}}
                <div class="field-group">
                    <label>2. Semester saat ini <span class="req">*</span></label>
                    <select name="semester" required>
                        <option value="">Pilih</option>
                        <option value="Semester 1 sampai 2" {{ old('semester') == 'Semester 1 sampai 2' ? 'selected' : '' }}>Semester 1 sampai 2</option>
                        <option value="Semester 3 sampai 4" {{ old('semester') == 'Semester 3 sampai 4' ? 'selected' : '' }}>Semester 3 sampai 4</option>
                        <option value="Semester 5 sampai 6" {{ old('semester') == 'Semester 5 sampai 6' ? 'selected' : '' }}>Semester 5 sampai 6</option>
                        <option value="Semester 7 ke atas" {{ old('semester') == 'Semester 7 ke atas' ? 'selected' : '' }}>Semester 7 ke atas</option>
                    </select>
                </div>

                {{-- 3. Mahasiswa Akuntansi --}}
                <div class="field-group">
                    <label>3. Apakah Anda mahasiswa Program Studi Akuntansi? <span class="req">*</span></label>
                    <select name="mahasiswa_akuntansi" required>
                        <option value="">Pilih</option>
                        <option value="Ya" {{ old('mahasiswa_akuntansi') == 'Ya' ? 'selected' : '' }}>Ya</option>
                        <option value="Tidak" {{ old('mahasiswa_akuntansi') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>

                {{-- 4. Pernah Belajar Akuntansi Manual --}}
                <div class="field-group">
                    <label>4. Apakah Anda pernah mempelajari pencatatan akuntansi manual? <span class="req">*</span></label>
                    <select name="pernah_belajar_manual" required>
                        <option value="">Pilih</option>
                        <option value="Ya" {{ old('pernah_belajar_manual') == 'Ya' ? 'selected' : '' }}>Ya</option>
                        <option value="Tidak" {{ old('pernah_belajar_manual') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>

                {{-- 5. Pernah Menggunakan Cloud Accounting --}}
                <div class="field-group">
                    <label>5. Apakah Anda pernah menggunakan aplikasi cloud accounting dalam pembelajaran? <span class="req">*</span></label>
                    <select name="pernah_pakai_cloud" required>
                        <option value="">Pilih</option>
                        <option value="Ya" {{ old('pernah_pakai_cloud') == 'Ya' ? 'selected' : '' }}>Ya</option>
                        <option value="Tidak" {{ old('pernah_pakai_cloud') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>

                {{-- 7. Frekuensi Menggunakan Cloud Accounting --}}
                <div class="field-group">
                    <label>7. Seberapa sering Anda menggunakan aplikasi cloud accounting dalam pembelajaran? <span class="req">*</span></label>
                    <select name="frekuensi_cloud" required>
                        <option value="">Pilih</option>
                        <option value="Sangat sering" {{ old('frekuensi_cloud') == 'Sangat sering' ? 'selected' : '' }}>Sangat sering</option>
                        <option value="Sering" {{ old('frekuensi_cloud') == 'Sering' ? 'selected' : '' }}>Sering</option>
                        <option value="Kadang-kadang" {{ old('frekuensi_cloud') == 'Kadang-kadang' ? 'selected' : '' }}>Kadang-kadang</option>
                        <option value="Jarang" {{ old('frekuensi_cloud') == 'Jarang' ? 'selected' : '' }}>Jarang</option>
                        <option value="Tidak pernah" {{ old('frekuensi_cloud') == 'Tidak pernah' ? 'selected' : '' }}>Tidak pernah</option>
                    </select>
                </div>

                {{-- 6. Aplikasi Cloud Accounting yang Pernah Digunakan --}}
                <div class="field-group field-group-full">
                    <label>6. Aplikasi cloud accounting yang pernah Anda gunakan (Pilih semua yang sesuai) <span class="req">*</span></label>
                    <div class="checkbox-options">
                        @php
                            $apps = [
                                'Accurate Online',
                                'Jurnal by Mekari',
                                'Zahir Online',
                                'MYOB berbasis online',
                                'Aplikasi lain',
                                'Belum pernah menggunakan'
                            ];
                            $oldApps = old('aplikasi_cloud_used', []);
                        @endphp
                        @foreach($apps as $app)
                            <label class="checkbox-label">
                                <input type="checkbox" name="aplikasi_cloud_used[]" value="{{ $app }}" {{ in_array($app, $oldApps) ? 'checked' : '' }}>
                                {{ $app }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            @php
                // Helper to render Likert Questions
                function renderLikertQuestion($number, $name, $text) {
                    $selected = old($name);
                    $html = '
                    <div class="q-card">
                        <div class="q-header">
                            <span class="q-num">' . $number . '</span>
                            <p class="q-text">' . htmlspecialchars($text) . '</p>
                        </div>
                        <div class="q-options">';
                    for ($val = 1; $val <= 5; $val++) {
                        $isChecked = $selected == $val ? 'checked' : '';
                        $lblDesc = '';
                        if ($val == 1) $lblDesc = 'STS';
                        if ($val == 2) $lblDesc = 'TS';
                        if ($val == 3) $lblDesc = 'N';
                        if ($val == 4) $lblDesc = 'S';
                        if ($val == 5) $lblDesc = 'SS';
                        
                        $html .= '
                            <label class="radio-label">
                                <input type="radio" name="' . $name . '" value="' . $val . '" ' . $isChecked . ' required>
                                <span class="radio-val">' . $val . '</span>
                                <span class="radio-lbl-desc">' . $lblDesc . '</span>
                            </label>';
                    }
                    $html .= '
                        </div>
                    </div>';
                    return $html;
                }
            @endphp

            {{-- ══════════════════════════════════════════════
                 SECTION C — Pengalaman terhadap Pencatatan Manual dan Cloud Accounting
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian C — Pengalaman terhadap Pencatatan Manual dan Cloud Accounting</h2>
            
            {!! renderLikertQuestion(8, 'c_1', 'Saya memahami alur pencatatan transaksi secara manual.') !!}
            {!! renderLikertQuestion(9, 'c_2', 'Saya merasa pencatatan manual membantu saya memahami dasar siklus akuntansi.') !!}
            {!! renderLikertQuestion(10, 'c_3', 'Saya merasa pencatatan manual membutuhkan waktu yang lebih lama dibandingkan cloud accounting.') !!}
            {!! renderLikertQuestion(11, 'c_4', 'Saya merasa pencatatan manual lebih mudah dipahami pada tahap awal belajar akuntansi.') !!}
            {!! renderLikertQuestion(12, 'c_5', 'Saya merasa cloud accounting lebih praktis dibandingkan pencatatan manual.') !!}
            {!! renderLikertQuestion(13, 'c_6', 'Saya merasa cloud accounting membantu mempercepat proses pencatatan transaksi.') !!}
            {!! renderLikertQuestion(14, 'c_7', 'Saya merasa cloud accounting membantu mengurangi kesalahan perhitungan.') !!}
            {!! renderLikertQuestion(15, 'c_8', 'Saya merasa penggunaan cloud accounting sesuai dengan kebutuhan dunia kerja saat ini.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION D — Dampak Cloud Accounting terhadap Pola Belajar Mahasiswa
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian D — Dampak Cloud Accounting terhadap Pola Belajar Mahasiswa</h2>

            {!! renderLikertQuestion(16, 'd_1', 'Penggunaan cloud accounting membuat saya belajar akuntansi dengan cara yang lebih praktis.') !!}
            {!! renderLikertQuestion(17, 'd_2', 'Penggunaan cloud accounting membuat saya lebih tertarik mempelajari akuntansi digital.') !!}
            {!! renderLikertQuestion(18, 'd_3', 'Penggunaan cloud accounting mendorong saya untuk lebih aktif mencari informasi tentang aplikasi akuntansi.') !!}
            {!! renderLikertQuestion(19, 'd_4', 'Penggunaan cloud accounting membuat proses belajar akuntansi menjadi lebih efisien.') !!}
            {!! renderLikertQuestion(20, 'd_5', 'Penggunaan cloud accounting membuat saya lebih mudah mengerjakan tugas akuntansi.') !!}
            {!! renderLikertQuestion(21, 'd_6', 'Penggunaan cloud accounting membuat saya lebih bergantung pada sistem otomatis.') !!}
            {!! renderLikertQuestion(22, 'd_7', 'Penggunaan cloud accounting membuat saya kurang teliti dalam memahami proses pencatatan secara manual.') !!}
            {!! renderLikertQuestion(23, 'd_8', 'Saya tetap perlu memahami pencatatan manual meskipun sudah menggunakan cloud accounting.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION E — Pemahaman Mahasiswa terhadap Siklus Akuntansi
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian E — Pemahaman Mahasiswa terhadap Siklus Akuntansi</h2>

            {!! renderLikertQuestion(24, 'e_1', 'Cloud accounting membantu saya memahami tahapan siklus akuntansi.') !!}
            {!! renderLikertQuestion(25, 'e_2', 'Cloud accounting membantu saya memahami proses input transaksi.') !!}
            {!! renderLikertQuestion(26, 'e_3', 'Cloud accounting membantu saya memahami proses penyusunan jurnal.') !!}
            {!! renderLikertQuestion(27, 'e_4', 'Cloud accounting membantu saya memahami proses posting ke buku besar.') !!}
            {!! renderLikertQuestion(28, 'e_5', 'Cloud accounting membantu saya memahami proses penyusunan laporan keuangan.') !!}
            {!! renderLikertQuestion(29, 'e_6', 'Saya dapat menghubungkan konsep akuntansi manual dengan penggunaan cloud accounting.') !!}
            {!! renderLikertQuestion(30, 'e_7', 'Saya merasa pemahaman siklus akuntansi tetap penting sebelum menggunakan aplikasi cloud accounting.') !!}
            {!! renderLikertQuestion(31, 'e_8', 'Saya merasa cloud accounting lebih cocok digunakan setelah mahasiswa memahami dasar akuntansi manual.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION F — Resistensi terhadap Penggunaan Cloud Accounting
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian F — Resistensi terhadap Penggunaan Cloud Accounting</h2>

            {!! renderLikertQuestion(32, 'f_1', 'Saya merasa cemas ketika pertama kali menggunakan cloud accounting.') !!}
            {!! renderLikertQuestion(33, 'f_2', 'Saya merasa cloud accounting sulit dipahami pada awal penggunaan.') !!}
            {!! renderLikertQuestion(34, 'f_3', 'Saya merasa lebih nyaman menggunakan pencatatan manual dibandingkan cloud accounting.') !!}
            {!! renderLikertQuestion(35, 'f_4', 'Saya khawatir melakukan kesalahan saat menggunakan cloud accounting.') !!}
            {!! renderLikertQuestion(36, 'f_5', 'Saya khawatir data yang disimpan dalam sistem cloud tidak aman.') !!}
            {!! renderLikertQuestion(37, 'f_6', 'Saya merasa keterampilan digital saya masih kurang untuk menggunakan cloud accounting.') !!}
            {!! renderLikertQuestion(38, 'f_7', 'Saya membutuhkan waktu untuk menyesuaikan diri dengan penggunaan cloud accounting.') !!}
            {!! renderLikertQuestion(39, 'f_8', 'Saya merasa perubahan dari pencatatan manual ke cloud accounting cukup membingungkan.') !!}
            {!! renderLikertQuestion(40, 'f_9', 'Saya merasa penggunaan cloud accounting menambah beban belajar.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION G — Adaptasi terhadap Penggunaan Cloud Accounting
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian G — Adaptasi terhadap Penggunaan Cloud Accounting</h2>

            {!! renderLikertQuestion(41, 'g_1', 'Saya bersedia mempelajari cloud accounting secara lebih mendalam.') !!}
            {!! renderLikertQuestion(42, 'g_2', 'Saya berusaha memahami fitur-fitur cloud accounting yang digunakan dalam pembelajaran.') !!}
            {!! renderLikertQuestion(43, 'g_3', 'Saya merasa semakin terbiasa menggunakan cloud accounting setelah beberapa kali latihan.') !!}
            {!! renderLikertQuestion(44, 'g_4', 'Saya merasa pendampingan dosen membantu proses adaptasi penggunaan cloud accounting.') !!}
            {!! renderLikertQuestion(45, 'g_5', 'Saya merasa latihan praktikum membantu saya memahami cloud accounting.') !!}
            {!! renderLikertQuestion(46, 'g_6', 'Saya merasa pengalaman menggunakan cloud accounting meningkatkan kesiapan saya menghadapi dunia kerja.') !!}
            {!! renderLikertQuestion(47, 'g_7', 'Saya merasa penguasaan cloud accounting penting bagi mahasiswa akuntansi.') !!}
            {!! renderLikertQuestion(48, 'g_8', 'Saya merasa cloud accounting dapat menjadi bekal kompetensi digital di bidang akuntansi.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION H — Persepsi terhadap Fleksibilitas Cloud Accounting
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian H — Persepsi terhadap Fleksibilitas Cloud Accounting</h2>

            {!! renderLikertQuestion(49, 'h_1', 'Saya merasa cloud accounting memudahkan akses data akuntansi kapan saja dan di mana saja.') !!}
            {!! renderLikertQuestion(50, 'h_2', 'Saya merasa fleksibilitas cloud accounting membuat pengerjaan tugas menjadi lebih mudah.') !!}
            {!! renderLikertQuestion(51, 'h_3', 'Saya merasa cloud accounting membantu kerja kelompok karena data dapat diakses secara online.') !!}
            {!! renderLikertQuestion(52, 'h_4', 'Saya merasa cloud accounting membuat proses pembelajaran lebih fleksibel.') !!}
            {!! renderLikertQuestion(53, 'h_5', 'Saya merasa fleksibilitas cloud accounting dapat menimbulkan tuntutan untuk selalu siap mengerjakan tugas.') !!}
            {!! renderLikertQuestion(54, 'h_6', 'Saya merasa akses cloud accounting kapan saja dapat mengganggu batas waktu belajar dan istirahat.') !!}
            {!! renderLikertQuestion(55, 'h_7', 'Saya merasa cloud accounting membuat mahasiswa lebih mudah diminta menyelesaikan pekerjaan di luar jam belajar.') !!}
            {!! renderLikertQuestion(56, 'h_8', 'Menurut saya, fleksibilitas cloud accounting lebih banyak memberikan manfaat daripada beban.') !!}
            {!! renderLikertQuestion(57, 'h_9', 'Menurut saya, fleksibilitas cloud accounting perlu diimbangi dengan batasan waktu penggunaan yang jelas.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION I — Kesimpulan Persepsi Responden
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian I — Kesimpulan Persepsi Responden</h2>

            {!! renderLikertQuestion(58, 'i_1', 'Secara umum, saya menerima penggunaan cloud accounting dalam pembelajaran akuntansi.') !!}
            {!! renderLikertQuestion(59, 'i_2', 'Secara umum, saya merasa cloud accounting membantu proses belajar akuntansi.') !!}
            {!! renderLikertQuestion(60, 'i_3', 'Secara umum, saya siap beradaptasi dengan perkembangan teknologi akuntansi digital.') !!}
            {!! renderLikertQuestion(61, 'i_4', 'Menurut saya, pembelajaran akuntansi sebaiknya menggabungkan pencatatan manual dan cloud accounting.') !!}
            {!! renderLikertQuestion(62, 'i_5', 'Menurut saya, cloud accounting perlu diajarkan secara bertahap agar mahasiswa lebih mudah beradaptasi.') !!}

            {{-- ══════════════════════════════════════════════
                 SECTION J — Pertanyaan Penutup
            ══════════════════════════════════════════════ --}}
            <h2 class="section-title">Bagian J — Pertanyaan Penutup</h2>

            <div class="identity-grid">
                {{-- 63. Metode Pembelajaran Terbanyak --}}
                <div class="field-group field-group-full">
                    <label>63. Menurut Anda, metode pembelajaran yang paling sesuai untuk mempelajari cloud accounting adalah: <span class="req">*</span></label>
                    <select name="penutup_metode" required style="width: 100%;">
                        <option value="">Pilih</option>
                        <option value="Praktikum langsung di laboratorium komputer" {{ old('penutup_metode') == 'Praktikum langsung di laboratorium komputer' ? 'selected' : '' }}>Praktikum langsung di laboratorium komputer</option>
                        <option value="Penjelasan teori terlebih dahulu" {{ old('penutup_metode') == 'Penjelasan teori terlebih dahulu' ? 'selected' : '' }}>Penjelasan teori terlebih dahulu</option>
                        <option value="Kombinasi teori dan praktik" {{ old('penutup_metode') == 'Kombinasi teori dan praktik' ? 'selected' : '' }}>Kombinasi teori dan praktik</option>
                        <option value="Tugas kelompok berbasis aplikasi" {{ old('penutup_metode') == 'Tugas kelompok berbasis aplikasi' ? 'selected' : '' }}>Tugas kelompok berbasis aplikasi</option>
                        <option value="Video tutorial mandiri" {{ old('penutup_metode') == 'Video tutorial mandiri' ? 'selected' : '' }}>Video tutorial mandiri</option>
                    </select>
                </div>

                {{-- 64. Kendala Utama --}}
                <div class="field-group field-group-full">
                    <label>64. Kendala utama yang Anda rasakan saat menggunakan cloud accounting adalah: <span class="req">*</span></label>
                    <select name="penutup_kendala" required style="width: 100%;">
                        <option value="">Pilih</option>
                        <option value="Kurang memahami fitur aplikasi" {{ old('penutup_kendala') == 'Kurang memahami fitur aplikasi' ? 'selected' : '' }}>Kurang memahami fitur aplikasi</option>
                        <option value="Jaringan internet tidak stabil" {{ old('penutup_kendala') == 'Jaringan internet tidak stabil' ? 'selected' : '' }}>Jaringan internet tidak stabil</option>
                        <option value="Takut salah input data" {{ old('penutup_kendala') == 'Takut salah input data' ? 'selected' : '' }}>Takut salah input data</option>
                        <option value="Kurang terbiasa dengan sistem digital" {{ old('penutup_kendala') == 'Kurang terbiasa dengan sistem digital' ? 'selected' : '' }}>Kurang terbiasa dengan sistem digital</option>
                        <option value="Khawatir terhadap keamanan data" {{ old('penutup_kendala') == 'Khawatir terhadap keamanan data' ? 'selected' : '' }}>Khawatir terhadap keamanan data</option>
                        <option value="Tidak ada kendala" {{ old('penutup_kendala') == 'Tidak ada kendala' ? 'selected' : '' }}>Tidak ada kendala</option>
                    </select>
                </div>

                {{-- 65. Bentuk Dukungan --}}
                <div class="field-group field-group-full">
                    <label>65. Bentuk dukungan yang paling Anda butuhkan dalam mempelajari cloud accounting adalah: <span class="req">*</span></label>
                    <select name="penutup_dukungan" required style="width: 100%;">
                        <option value="">Pilih</option>
                        <option value="Bimbingan langsung dari dosen" {{ old('penutup_dukungan') == 'Bimbingan langsung dari dosen' ? 'selected' : '' }}>Bimbingan langsung dari dosen</option>
                        <option value="Modul atau panduan tertulis" {{ old('penutup_dukungan') == 'Modul atau panduan tertulis' ? 'selected' : '' }}>Modul atau panduan tertulis</option>
                        <option value="Video tutorial" {{ old('penutup_dukungan') == 'Video tutorial' ? 'selected' : '' }}>Video tutorial</option>
                        <option value="Latihan praktikum rutin" {{ old('penutup_dukungan') == 'Latihan praktikum rutin' ? 'selected' : '' }}>Latihan praktikum rutin</option>
                        <option value="Simulasi kasus seperti dunia kerja" {{ old('penutup_dukungan') == 'Simulasi kasus seperti dunia kerja' ? 'selected' : '' }}>Simulasi kasus seperti dunia kerja</option>
                    </select>
                </div>
            </div>

            {{-- Submit --}}
            <div class="submit-wrap">
                <button type="submit" class="btn-submit">Kirim Kuesioner</button>
            </div>
        </form>

        <footer class="form-footer">
            <p>&copy; {{ date('Y') }} Cloud Accounting Research &mdash; Universitas Bina Sehat PPNI Mojokerto</p>
        </footer>
    </div>

</body>
</html>
