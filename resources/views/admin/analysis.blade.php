<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Data &amp; Kisi-kisi — Cloud Accounting Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0284c7;
            --primary-hover: #0369a1;
            --primary-light: #f0f9ff;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #0f172a;
            --text-light: #475569;
            --border: #e2e8f0;
            
            /* Status Colors */
            --success: #0d9488;
            --success-light: #f0fdfa;
            --warning: #ea580c;
            --warning-light: #fff7ed;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --info: #0284c7;
            --info-light: #f0f9ff;
            
            /* Likert Scale Colors */
            --scale-1: #ef4444; /* STS */
            --scale-2: #f97316; /* TS */
            --scale-3: #94a3b8; /* N */
            --scale-4: #0284c7; /* S */
            --scale-5: #0d9488; /* SS */
            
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
            position: sticky; top: 0; z-index: 100;
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 0 24px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .navbar-brand {
            font-weight: 800; font-size: 1.15rem;
            color: var(--primary); text-decoration: none; letter-spacing: -0.3px;
        }
        .navbar-right { display: flex; align-items: center; gap: 18px; }
        .navbar-user { font-size: .875rem; color: var(--text-light); }
        .navbar-user strong { color: var(--text); font-weight: 600; }
        .nav-link {
            font-size: .875rem; font-weight: 600; color: var(--text-light);
            text-decoration: none; padding: 6px 14px; border-radius: 8px; transition: all .2s;
        }
        .nav-link:hover, .nav-link.active { color: var(--primary); background: rgba(2,132,199,.06); }
        .btn-logout {
            background: none; border: 1px solid var(--border); font-family: inherit;
            font-size: .8rem; font-weight: 600; color: #ef4444;
            padding: 6px 16px; border-radius: 8px; cursor: pointer; transition: all .2s;
        }
        .btn-logout:hover { background: #fef2f2; border-color: #fecaca; }

        /* ── Container ── */
        .container { max-width: 1120px; margin: 0 auto; padding: 32px 24px 64px; }

        /* ── Header ── */
        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 28px; flex-wrap: wrap; gap: 16px;
        }
        .page-title { font-size: 1.6rem; font-weight: 800; color: var(--text); letter-spacing: -0.5px; }
        .respondent-badge {
            background: var(--primary-light); color: var(--primary);
            font-weight: 700; font-size: .85rem; padding: 6px 16px; border-radius: 20px;
        }

        /* ── Grid Layouts ── */
        .grid-2 {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(480px, 1fr));
            gap: 24px; margin-bottom: 24px;
        }

        /* ── Cards ── */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 24px;
            margin-bottom: 24px;
            animation: fadeUp .35s ease;
        }
        .card-title {
            font-size: 1.1rem; font-weight: 700;
            margin-bottom: 18px; color: var(--text);
            display: flex; align-items: center; gap: 10px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 12px;
        }
        .card-title .icon {
            width: 28px; height: 28px; border-radius: 6px;
            background: rgba(2,132,199,.08); color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; font-weight: 800;
        }

        /* ── Alert/Notice Box ── */
        .research-notice {
            background: var(--info-light); border: 1px solid #bae6fd;
            color: #0369a1; border-radius: var(--radius); padding: 18px 20px;
            margin-bottom: 24px; font-size: .9rem;
        }
        .research-notice h4 { font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }

        /* ── Reliability Card ── */
        .reliability-card {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 24px; border-radius: var(--radius);
            margin-bottom: 24px; border: 1px solid var(--border);
            background: var(--card-bg); box-shadow: var(--shadow);
        }
        .reliability-info { display: flex; flex-direction: column; gap: 2px; }
        .reliability-label { font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--text-light); }
        .reliability-val { font-size: 1.8rem; font-weight: 800; color: var(--text); }
        .reliability-status {
            padding: 6px 14px; border-radius: 8px; font-weight: 600; font-size: .85rem;
        }
        .status-reliable { background: var(--success-light); color: var(--success); }
        .status-unreliable { background: var(--warning-light); color: var(--warning); }
        .status-none { background: var(--danger-light); color: var(--danger); }

        /* ── Progress Indicators ── */
        .progress-list { display: flex; flex-direction: column; gap: 12px; }
        .progress-item { display: flex; flex-direction: column; gap: 4px; }
        .progress-header { display: flex; justify-content: space-between; font-size: .82rem; color: var(--text-light); }
        .progress-name { font-weight: 600; color: var(--text); }
        .progress-bg { height: 8px; width: 100%; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--primary); border-radius: 4px; }

        /* ── Tables ── */
        table { width: 100%; border-collapse: collapse; font-size: .875rem; text-align: left; }
        thead th { background: #f8fafc; font-weight: 600; color: var(--text-light); padding: 12px 16px; border-bottom: 2px solid var(--border); font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; }
        tbody td { padding: 12px 16px; border-bottom: 1px solid var(--border); }
        tbody tr:last-child td { border-bottom: none; }

        /* ── Badges ── */
        .badge { display: inline-block; padding: 3px 8px; border-radius: 6px; font-weight: 600; font-size: .75rem; text-align: center; }
        .badge-d { background: var(--primary-light); color: var(--primary); }
        .badge-st { background: #ccfbf1; color: #14b8a6; } /* Sangat Tinggi */
        .badge-t { background: #e0f2fe; color: #0284c7; } /* Tinggi */
        .badge-s { background: #fef9c3; color: #ca8a04; } /* Sedang */
        .badge-r { background: #ffedd5; color: #ea580c; } /* Rendah */
        .badge-sr { background: #fee2e2; color: #ef4444; } /* Sangat Rendah */

        /* ── Discussion Section ── */
        .discussion-section {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 28px; margin-bottom: 24px; box-shadow: var(--shadow);
        }
        .disc-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 18px; letter-spacing: -0.4px; }
        .disc-item { margin-bottom: 20px; }
        .disc-item:last-child { margin-bottom: 0; }
        .disc-heading { font-weight: 700; font-size: .95rem; color: var(--text); margin-bottom: 6px; }
        .disc-text { font-size: .9rem; color: var(--text-light); line-height: 1.7; }

        /* ── Stacked Bar for Items ── */
        .dim-section { margin-top: 36px; }
        .dim-section-title { font-size: 1.15rem; font-weight: 800; color: var(--text); margin-bottom: 16px; border-bottom: 2px solid var(--border); padding-bottom: 8px; display: flex; align-items: center; gap: 8px; }
        .question-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 18px; margin-bottom: 12px; box-shadow: var(--shadow); }
        .q-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 14px; }
        .q-title { display: flex; gap: 10px; font-size: .88rem; font-weight: 600; color: var(--text); }
        .q-num { background: var(--primary-light); color: var(--primary); font-weight: 800; min-width: 24px; height: 24px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: .78rem; flex-shrink: 0; }
        .q-mean { font-size: .8rem; font-weight: 700; color: var(--primary); background: var(--primary-light); padding: 2px 10px; border-radius: 12px; white-space: nowrap; }
        .stacked-bar-container { display: flex; flex-direction: column; gap: 6px; }
        .stacked-bar { height: 16px; width: 100%; display: flex; border-radius: 4px; overflow: hidden; background: #f1f5f9; }
        .seg { height: 100%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: .7rem; font-weight: 700; }
        .seg-1 { background: var(--scale-1); }
        .seg-2 { background: var(--scale-2); }
        .seg-3 { background: var(--scale-3); }
        .seg-4 { background: var(--scale-4); }
        .seg-5 { background: var(--scale-5); }
        .bar-legend { display: flex; flex-wrap: wrap; gap: 4px 16px; margin-top: 4px; font-size: .72rem; color: var(--text-light); }
        .leg-item { display: flex; align-items: center; gap: 5px; }
        .dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
        .dot-1 { background: var(--scale-1); }
        .dot-2 { background: var(--scale-2); }
        .dot-3 { background: var(--scale-3); }
        .dot-4 { background: var(--scale-4); }
        .dot-5 { background: var(--scale-5); }

        /* ── Empty State ── */
        .empty-state { text-align: center; padding: 64px 24px; }
        .empty-icon { font-size: 3rem; margin-bottom: 12px; color: var(--text-light); opacity: 0.4; }
        .empty-state h2 { font-size: 1.4rem; font-weight: 800; color: var(--text); margin-bottom: 6px; }
        .empty-state p { font-size: .95rem; color: var(--text-light); max-width: 480px; margin: 0 auto; }

        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
            .navbar-user { display: none; }
            .reliability-card { flex-direction: column; align-items: flex-start; gap: 12px; }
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
            <a href="{{ route('admin.analysis') }}" class="nav-link active">Analisis Data</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        {{-- ── Header ── --}}
        <div class="page-header">
            <h1 class="page-title">Analisis Statistik &amp; Pembahasan</h1>
            <span class="respondent-badge">Total: {{ $totalRespondents }} Responden</span>
        </div>

        {{-- ── Research Notice ── --}}
        <div class="research-notice">
            <h4>💡 Informasi Analisis Penelitian</h4>
            Kuesioner ini dirancang untuk mengukur tingkat <strong>Resistensi dan Adaptasi Teknologi</strong> mahasiswa Akuntansi pada peralihan ke Cloud Accounting. Data dihitung real-time mencakup uji konsistensi internal instrumen dan sebaran deskriptif per butir pertanyaan.
        </div>

        @if($totalRespondents == 0)
            <div class="card">
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </div>
                    <h2>Belum ada data masuk</h2>
                    <p>Statistik deskriptif, tabulasi silang, dan pembahasan otomatis akan ditampilkan setelah responden mengisi kuesioner.</p>
                </div>
            </div>
        @else
            {{-- ── Cronbach's Alpha Reliability ── --}}
            <div class="reliability-card">
                <div class="reliability-info">
                    <span class="reliability-label">Reliabilitas Instrumen (Cronbach's Alpha - 55 Butir Likert)</span>
                    <span class="reliability-val">
                        {{ is_null($cronbachAlpha) ? 'N/A' : number_format($cronbachAlpha, 3) }}
                    </span>
                </div>
                <div>
                    @if(is_null($cronbachAlpha))
                        <span class="reliability-status status-none">Butuh N >= 2 responden</span>
                    @elseif($cronbachAlpha >= 0.70)
                        <span class="reliability-status status-reliable">Reliabel (&ge; 0.70)</span>
                    @else
                        <span class="reliability-status status-unreliable">Kurang Reliabel (&lt; 0.70)</span>
                    @endif
                </div>
            </div>

            {{-- ── Demographics Section B ── --}}
            <div class="grid-2">
                {{-- Semester & Jenis Kelamin --}}
                <div class="card">
                    <div class="card-title">
                        <span class="icon">B1</span>
                        Semester &amp; Jenis Kelamin
                    </div>
                    <div style="display:flex; flex-direction:column; gap:24px">
                        <div>
                            <h4 style="font-size:.85rem; text-transform:uppercase; color:var(--text-light); margin-bottom:10px">Semester Responden</h4>
                            <div class="progress-list">
                                @foreach($semesterCounts as $sem => $count)
                                    @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                    <div class="progress-item">
                                        <div class="progress-header">
                                            <span class="progress-name">{{ $sem }}</span>
                                            <span class="progress-val">{{ $count }} orang ({{ number_format($pct, 2) }}%)</span>
                                        </div>
                                        <div class="progress-bg">
                                            <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <h4 style="font-size:.85rem; text-transform:uppercase; color:var(--text-light); margin-bottom:10px">Jenis Kelamin</h4>
                            <div class="progress-list">
                                @foreach($genderCounts as $gen => $count)
                                    @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                    <div class="progress-item">
                                        <div class="progress-header">
                                            <span class="progress-name">{{ $gen }}</span>
                                            <span class="progress-val">{{ $count }} orang ({{ number_format($pct, 2) }}%)</span>
                                        </div>
                                        <div class="progress-bg">
                                            <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Latar Pendidikan & Pengalaman Akuntansi --}}
                <div class="card">
                    <div class="card-title">
                        <span class="icon">B2</span>
                        Status &amp; Pengalaman Responden
                    </div>
                    <div style="display:flex; flex-direction:column; gap:16px">
                        <div style="display:grid; grid-template-columns:1fr; gap:12px">
                            <div>
                                <h4 style="font-size:.78rem; text-transform:uppercase; color:var(--text-light); margin-bottom:6px">Mahasiswa Akuntansi?</h4>
                                <div class="progress-list">
                                    @foreach($mahasiswaCounts as $key => $count)
                                        @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                        <div class="progress-item">
                                            <div class="progress-header" style="font-size:.78rem">
                                                <span>{{ $key }}</span>
                                                <span>{{ $count }} org ({{ number_format($pct, 1) }}%)</span>
                                            </div>
                                            <div class="progress-bg" style="height:6px">
                                                <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <h4 style="font-size:.78rem; text-transform:uppercase; color:var(--text-light); margin-bottom:6px">Pernah Belajar Akuntansi Manual?</h4>
                                <div class="progress-list">
                                    @foreach($belajarManualCounts as $key => $count)
                                        @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                        <div class="progress-item">
                                            <div class="progress-header" style="font-size:.78rem">
                                                <span>{{ $key }}</span>
                                                <span>{{ $count }} org ({{ number_format($pct, 1) }}%)</span>
                                            </div>
                                            <div class="progress-bg" style="height:6px">
                                                <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <h4 style="font-size:.78rem; text-transform:uppercase; color:var(--text-light); margin-bottom:6px">Pernah Belajar Cloud Accounting?</h4>
                                <div class="progress-list">
                                    @foreach($pakaiCloudCounts as $key => $count)
                                        @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                        <div class="progress-item">
                                            <div class="progress-header" style="font-size:.78rem">
                                                <span>{{ $key }}</span>
                                                <span>{{ $count }} org ({{ number_format($pct, 1) }}%)</span>
                                            </div>
                                            <div class="progress-bg" style="height:6px">
                                                <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Demographics Apps & Frequency ── --}}
            <div class="grid-2">
                {{-- Aplikasi yang Pernah Digunakan --}}
                <div class="card">
                    <div class="card-title">
                        <span class="icon">B3</span>
                        Aplikasi Cloud yang Digunakan
                    </div>
                    <div class="progress-list">
                        @foreach($appFrequencies as $app => $count)
                            @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                            <div class="progress-item">
                                <div class="progress-header">
                                    <span class="progress-name">{{ $app }}</span>
                                    <span class="progress-val">{{ $count }} org ({{ number_format($pct, 2) }}%)</span>
                                </div>
                                <div class="progress-bg">
                                    <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Frekuensi Penggunaan --}}
                <div class="card">
                    <div class="card-title">
                        <span class="icon">B4</span>
                        Frekuensi Pembelajaran Cloud
                    </div>
                    <div class="progress-list">
                        @foreach($frekuensiCloudCounts as $freq => $count)
                            @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                            <div class="progress-item">
                                <div class="progress-header">
                                    <span class="progress-name">{{ $freq }}</span>
                                    <span class="progress-val">{{ $count }} org ({{ number_format($pct, 2) }}%)</span>
                                </div>
                                <div class="progress-bg">
                                    <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ── Section J closing questions distributions ── --}}
            <div class="card">
                <div class="card-title">
                    <span class="icon">J</span>
                    Bagian J — Distribusi Jawaban Penutup
                </div>
                <div style="display:flex; flex-direction:column; gap:24px">
                    <div>
                        <h4 style="font-size:.85rem; text-transform:uppercase; color:var(--text-light); margin-bottom:10px">63. Metode pembelajaran paling sesuai untuk cloud accounting:</h4>
                        <div class="progress-list">
                            @foreach($metodeCounts as $val => $count)
                                @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                <div class="progress-item">
                                    <div class="progress-header">
                                        <span class="progress-name">{{ $val }}</span>
                                        <span class="progress-val">{{ $count }} org ({{ number_format($pct, 1) }}%)</span>
                                    </div>
                                    <div class="progress-bg" style="height:6px">
                                        <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h4 style="font-size:.85rem; text-transform:uppercase; color:var(--text-light); margin-bottom:10px">64. Kendala utama saat menggunakan cloud accounting:</h4>
                        <div class="progress-list">
                            @foreach($kendalaCounts as $val => $count)
                                @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                <div class="progress-item">
                                    <div class="progress-header">
                                        <span class="progress-name">{{ $val }}</span>
                                        <span class="progress-val">{{ $count }} org ({{ number_format($pct, 1) }}%)</span>
                                    </div>
                                    <div class="progress-bg" style="height:6px">
                                        <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h4 style="font-size:.85rem; text-transform:uppercase; color:var(--text-light); margin-bottom:10px">65. Bentuk dukungan yang paling dibutuhkan:</h4>
                        <div class="progress-list">
                            @foreach($dukunganCounts as $val => $count)
                                @php $pct = $totalRespondents > 0 ? ($count / $totalRespondents) * 100 : 0; @endphp
                                <div class="progress-item">
                                    <div class="progress-header">
                                        <span class="progress-name">{{ $val }}</span>
                                        <span class="progress-val">{{ $count }} org ({{ number_format($pct, 1) }}%)</span>
                                    </div>
                                    <div class="progress-bg" style="height:6px">
                                        <div class="progress-fill" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Dimension Stats Table ── --}}
            <div class="card" style="padding:0; overflow:hidden">
                <div style="padding:24px 24px 12px 24px">
                    <h3 style="font-size:1.1rem; font-weight:700; color:var(--text); display:flex; align-items:center; gap:10px">
                        <span class="icon" style="width: 28px; height: 28px; border-radius: 6px; background: rgba(2,132,199,.08); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: .9rem; font-weight: 800">D</span>
                        Statistik Deskriptif per Dimensi (Rata-Rata Aspek)
                    </h3>
                </div>
                <div style="overflow-x:auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Dimensi/Aspek</th>
                                <th>Indikator Aspek</th>
                                <th style="text-align:right">Rata-rata Butir</th>
                                <th style="text-align:right">SD</th>
                                <th style="text-align:right">Min Aspek</th>
                                <th style="text-align:right">Max Aspek</th>
                                <th style="text-align:center">Interpretasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $dimIndicators = [
                                    'C' => 'Pemahaman akuntansi manual, kepraktisan, kecepatan, akurasi, relevansi dunia kerja',
                                    'D' => 'Kepraktisan pola belajar, ketertarikan teknologi, kemudahan tugas, ketergantungan otomatis',
                                    'E' => 'Pemahaman tahapan siklus akuntansi, jurnal, buku besar, laporan keuangan',
                                    'F' => 'Kecemasan awal, tingkat kesulitan, kenyamanan manual, kekhawatiran keamanan',
                                    'G' => 'Kemauan belajar mandiri, praktikum, pendampingan dosen, kesiapan dunia kerja',
                                    'H' => 'Akses data di mana saja, pengerjaan tugas fleksibel, gangguan batas waktu belajar',
                                    'I' => 'Penerimaan teknologi cloud, efisiensi belajar, rekomendasi pembelajaran bertahap',
                                ];
                            @endphp
                            @foreach($dimensionStats as $key => $stat)
                                @php
                                    $numItems = $stat['mean_item'] > 0 ? $stat['mean_total'] / $stat['mean_item'] : 1;
                                @endphp
                                <tr>
                                    <td><span class="badge badge-d">{{ $key }}</span></td>
                                    <td><strong>{{ $stat['title'] }}</strong></td>
                                    <td><span style="font-size:.78rem; color:var(--text-light)">{{ $dimIndicators[$key] }}</span></td>
                                    <td style="text-align:right; font-weight:700; color:var(--primary)">{{ number_format($stat['mean_item'], 2) }}</td>
                                    <td style="text-align:right">{{ number_format($stat['sd'], 2) }}</td>
                                    <td style="text-align:right">{{ number_format($stat['min'], 2) }}</td>
                                    <td style="text-align:right">{{ number_format($stat['max'], 2) }}</td>
                                    <td style="text-align:center">
                                        @if($stat['interpretation'] === 'Sangat Tinggi')
                                            <span class="badge badge-st">Sangat Tinggi</span>
                                        @elseif($stat['interpretation'] === 'Tinggi')
                                            <span class="badge badge-t">Tinggi</span>
                                        @elseif($stat['interpretation'] === 'Sedang')
                                            <span class="badge badge-s">Sedang</span>
                                        @elseif($stat['interpretation'] === 'Rendah')
                                            <span class="badge badge-r">Rendah</span>
                                        @else
                                            <span class="badge badge-sr">Sangat Rendah</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ── Cross Tabulation Tables ── --}}
            <div class="grid-2">
                {{-- 5. Tabulasi Silang Berdasarkan Semester --}}
                <div class="card" style="padding:0; overflow:hidden">
                    <div style="padding:24px 24px 12px 24px">
                        <h3 style="font-size:1.05rem; font-weight:700; color:var(--text); display:flex; align-items:center; gap:8px">
                            <span class="icon" style="width: 26px; height: 26px; border-radius: 6px; background: rgba(2,132,199,.08); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: .85rem; font-weight: 800">T1</span>
                            Tabulasi Silang Rata-Rata per Semester
                        </h3>
                    </div>
                    <div style="overflow-x:auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>Dimensi</th>
                                    <th style="text-align:right; font-size:.7rem">Smt 1-2</th>
                                    <th style="text-align:right; font-size:.7rem">Smt 3-4</th>
                                    <th style="text-align:right; font-size:.7rem">Smt 5-6</th>
                                    <th style="text-align:right; font-size:.7rem">Smt 7+</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($crossSemester as $key => $row)
                                    <tr>
                                        <td><strong>{{ $row['title'] }}</strong> <span class="badge badge-d" style="font-size:.65rem; padding:1px 5px">{{ $key }}</span></td>
                                        <td style="text-align:right; font-weight:{{ $row['Semester 1 sampai 2'] > 0 ? '600' : 'normal' }}">{{ $row['Semester 1 sampai 2'] > 0 ? number_format($row['Semester 1 sampai 2'], 2) : '-' }}</td>
                                        <td style="text-align:right; font-weight:{{ $row['Semester 3 sampai 4'] > 0 ? '600' : 'normal' }}">{{ $row['Semester 3 sampai 4'] > 0 ? number_format($row['Semester 3 sampai 4'], 2) : '-' }}</td>
                                        <td style="text-align:right; font-weight:{{ $row['Semester 5 sampai 6'] > 0 ? '600' : 'normal' }}">{{ $row['Semester 5 sampai 6'] > 0 ? number_format($row['Semester 5 sampai 6'], 2) : '-' }}</td>
                                        <td style="text-align:right; font-weight:{{ $row['Semester 7 ke atas'] > 0 ? '600' : 'normal' }}">{{ $row['Semester 7 ke atas'] > 0 ? number_format($row['Semester 7 ke atas'], 2) : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- 6. Tabulasi Silang Berdasarkan Pernah Belajar Akuntansi Manual --}}
                <div class="card" style="padding:0; overflow:hidden">
                    <div style="padding:24px 24px 12px 24px">
                        <h3 style="font-size:1.05rem; font-weight:700; color:var(--text); display:flex; align-items:center; gap:8px">
                            <span class="icon" style="width: 26px; height: 26px; border-radius: 6px; background: rgba(2,132,199,.08); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: .85rem; font-weight: 800">T2</span>
                            Tabulasi Silang Belajar Akuntansi Manual
                        </h3>
                    </div>
                    <div style="overflow-x:auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>Dimensi</th>
                                    <th style="text-align:right">Pernah Belajar Manual</th>
                                    <th style="text-align:right">Belum Pernah Belajar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($crossBelajar as $key => $row)
                                    <tr>
                                        <td><strong>{{ $row['title'] }}</strong> <span class="badge badge-d" style="font-size:.65rem; padding:1px 5px">{{ $key }}</span></td>
                                        <td style="text-align:right; font-weight:{{ $row['Ya'] > 0 ? '600' : 'normal' }}">{{ $row['Ya'] > 0 ? number_format($row['Ya'], 2) : '-' }}</td>
                                        <td style="text-align:right; font-weight:{{ $row['Tidak'] > 0 ? '600' : 'normal' }}">{{ $row['Tidak'] > 0 ? number_format($row['Tidak'], 2) : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ── Automatic discussion ── --}}
            <div class="discussion-section">
                <h3 class="disc-title">Pembahasan Hasil &amp; Kesimpulan Penelitian (Otomatis)</h3>
                
                {{-- Pembahasan 1: Pengalaman Manual vs Cloud --}}
                <div class="disc-item">
                    <div class="disc-heading">1. Persepsi Kepraktisan dan Relevansi Cloud Accounting (Aspek C &amp; E)</div>
                    <div class="disc-text">
                        Rata-rata aspek Pengalaman Manual dan Cloud (C) sebesar <strong>{{ number_format($dimensionStats['C']['mean_item'], 2) }}</strong> (interpretasi: <strong>{{ $dimensionStats['C']['interpretation'] }}</strong>). Sementara pemahaman terhadap siklus akuntansi menggunakan teknologi (E) bernilai <strong>{{ number_format($dimensionStats['E']['mean_item'], 2) }}</strong> (interpretasi: <strong>{{ $dimensionStats['E']['interpretation'] }}</strong>).
                        @if($dimensionStats['C']['mean_item'] >= 3.41)
                            Mahasiswa akuntansi Universitas Bina Sehat PPNI cenderung sepakat bahwa sistem cloud accounting memberikan kepraktisan, kecepatan pencatatan, dan relevansi yang tinggi dengan kebutuhan dunia kerja saat ini jika dibandingkan pencatatan manual. Namun, mereka tetap meyakini bahwa pemahaman pencatatan transaksi manual di awal sangat membantu dalam membangun logika dasar siklus akuntansi sebelum beralih ke cloud accounting.
                        @else
                            Mahasiswa masih bersikap netral atau cenderung nyaman dengan sistem pencatatan manual di mana konsep dasar transaksi manual dinilai sebagai pondasi yang sangat dominan.
                        @endif
                    </div>
                </div>

                {{-- Pembahasan 2: Resistensi vs Adaptasi --}}
                <div class="disc-item">
                    <div class="disc-heading">2. Perbandingan Resistensi dan Kesiapan Adaptasi Mahasiswa (Aspek F &amp; G)</div>
                    <div class="disc-text">
                        Rata-rata aspek Resistensi (F) adalah <strong>{{ number_format($dimensionStats['F']['mean_item'], 2) }}</strong> (kategori: <strong>{{ $dimensionStats['F']['interpretation'] }}</strong>) dan aspek Adaptasi (G) sebesar <strong>{{ number_format($dimensionStats['G']['mean_item'], 2) }}</strong> (kategori: <strong>{{ $dimensionStats['G']['interpretation'] }}</strong>).
                        @if($dimensionStats['G']['mean_item'] > $dimensionStats['F']['mean_item'])
                            Secara rata-rata, tingkat <strong>Adaptasi</strong> mahasiswa lebih tinggi dibandingkan tingkat <strong>Resistensi</strong> mereka. Hal ini menunjukkan bahwa mahasiswa secara umum menyambut positif dan bersedia mempelajari cloud accounting secara lebih mendalam, meskipun masih terdapat kecemasan awal, ketakutan salah input data, dan kekhawatiran tentang keamanan data cloud (Aspek F). Peran pendampingan dosen serta praktikum di laboratorium menjadi penentu keberhasilan adaptasi mereka.
                        @else
                            Tingkat resistensi mahasiswa terpantau cukup tinggi atau setara dengan tingkat adaptasi. Faktor kenyamanan menggunakan manual serta kecemasan akan keamanan data di sistem digital masih menjadi hambatan psikologis dalam transisi teknologi ini.
                        @endif
                    </div>
                </div>
            </div>

            {{-- ── Item Stats Breakdown ── --}}
            @php
                $instruments = [
                    [
                        'key' => 'C',
                        'title' => 'Dimensi C: Pengalaman terhadap Pencatatan Manual dan Cloud Accounting (Item 8-15)',
                        'prefix' => 'c',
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
                        'title' => 'Dimensi D: Dampak Cloud Accounting terhadap Pola Belajar Mahasiswa (Item 16-23)',
                        'prefix' => 'd',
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
                        'title' => 'Dimensi E: Pemahaman Mahasiswa terhadap Siklus Akuntansi (Item 24-31)',
                        'prefix' => 'e',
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
                        'title' => 'Dimensi F: Resistensi terhadap Penggunaan Cloud Accounting (Item 32-40)',
                        'prefix' => 'f',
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
                        'title' => 'Dimensi G: Adaptasi terhadap Penggunaan Cloud Accounting (Item 41-48)',
                        'prefix' => 'g',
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
                        'title' => 'Dimensi H: Persepsi terhadap Fleksibilitas Cloud Accounting (Item 49-57)',
                        'prefix' => 'h',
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
                        'title' => 'Dimensi I: Kesimpulan Persepsi Responden (Item 58-62)',
                        'prefix' => 'i',
                        'questions' => [
                            'Secara umum, saya menerima penggunaan cloud accounting dalam pembelajaran akuntansi.',
                            'Secara umum, saya merasa cloud accounting membantu proses belajar akuntansi.',
                            'Secara umum, saya siap beradaptasi dengan perkembangan teknologi akuntansi digital.',
                            'Menurut saya, pembelajaran akuntansi sebaiknya menggabungkan pencatatan manual dan cloud accounting.',
                            'Menurut saya, cloud accounting perlu diajarkan secara bertahap agar mahasiswa lebih mudah beradaptasi.',
                        ]
                    ]
                ];
                
                $absoluteItemCounter = 8;
            @endphp

            @foreach($instruments as $ins)
                <div class="dim-section">
                    <h2 class="dim-section-title">
                        <span class="badge badge-d" style="font-size:.9rem; padding:5px 12px">{{ $ins['key'] }}</span>
                        {{ $ins['title'] }}
                    </h2>

                    @foreach($ins['questions'] as $idx => $qtext)
                        @php
                            $fname = $ins['prefix'] . '_' . ($idx + 1);
                            $stats = $itemStats[$fname] ?? ['mean' => 0, 'freq' => [1=>0, 2=>0, 3=>0, 4=>0, 5=>0]];
                            $mean = $stats['mean'];
                            $freq = $stats['freq'];
                            $currentNum = $absoluteItemCounter++;
                        @endphp
                        <div class="question-card">
                            <div class="q-header">
                                <div class="q-title">
                                    <span class="q-num">{{ $currentNum }}</span>
                                    <span>{{ $qtext }}</span>
                                </div>
                                <span class="q-mean">Mean: {{ number_format($mean, 2) }}</span>
                            </div>

                            <div class="stacked-bar-container">
                                <div class="stacked-bar">
                                    @for($s = 1; $s <= 5; $s++)
                                        @php 
                                            $cnt = $freq[$s];
                                            $pct = $totalRespondents > 0 ? ($cnt / $totalRespondents) * 100 : 0;
                                        @endphp
                                        @if($pct > 0)
                                            <div class="seg seg-{{ $s }}" style="width: {{ $pct }}%" title="Skor {{ $s }}: {{ $cnt }} orang ({{ number_format($pct, 2) }}%)">
                                                @if($pct >= 6)
                                                    {{ number_format($pct, 1) }}%
                                                @endif
                                            </div>
                                        @endif
                                    @endfor
                                </div>
                                <div class="bar-legend">
                                    <span class="leg-item"><span class="dot dot-1"></span> STS: {{ $freq[1] }} org ({{ number_format($totalRespondents > 0 ? ($freq[1]/$totalRespondents)*100 : 0, 1) }}%)</span>
                                    <span class="leg-item"><span class="dot dot-2"></span> TS: {{ $freq[2] }} org ({{ number_format($totalRespondents > 0 ? ($freq[2]/$totalRespondents)*100 : 0, 1) }}%)</span>
                                    <span class="leg-item"><span class="dot dot-3"></span> N: {{ $freq[3] }} org ({{ number_format($totalRespondents > 0 ? ($freq[3]/$totalRespondents)*100 : 0, 1) }}%)</span>
                                    <span class="leg-item"><span class="dot dot-4"></span> S: {{ $freq[4] }} org ({{ number_format($totalRespondents > 0 ? ($freq[4]/$totalRespondents)*100 : 0, 1) }}%)</span>
                                    <span class="leg-item"><span class="dot dot-5"></span> SS: {{ $freq[5] }} org ({{ number_format($totalRespondents > 0 ? ($freq[5]/$totalRespondents)*100 : 0, 1) }}%)</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>
