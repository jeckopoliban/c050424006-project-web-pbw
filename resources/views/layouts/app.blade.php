<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SINIDA - Sistem Informasi Nilai & Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --sinida-accent: #004d5a;
            --sinida-accent-2: #005c6c;
            --sinida-bg-1: #001e24;
            --sinida-bg-2: #001417;
            --sinida-text: #eef5f2;
        }

        body{
            font-family: 'Poppins', sans-serif;
        }

        /* Global background (override per-view inline gradients) */
        body,
        body.siswa-page,
        body.guru-page,
        body.admin-page,
        body.dashboard-page {
            background:
                radial-gradient(900px circle at 18% 18%, rgba(0,77,90,0.55), transparent 58%),
                radial-gradient(750px circle at 82% 25%, rgba(0,77,90,0.35), transparent 55%),
                radial-gradient(650px circle at 50% 110%, rgba(255,255,255,0.08), transparent 55%),
                linear-gradient(145deg, var(--sinida-bg-1), var(--sinida-accent) 55%, var(--sinida-bg-2)) !important;
        }
        body{ color: var(--sinida-text); }

        /* Navbar theme */
        .navbar.bg-primary{ background-color: var(--sinida-accent) !important; }
        .navbar{
            box-shadow: 0 18px 48px rgba(0,0,0,0.35);
            position: relative;
        }
        .navbar::after{
            content:"";
            position:absolute;
            left:0; right:0; bottom:0;
            height:1px;
            background: linear-gradient(90deg, rgba(255,255,255,0.08), rgba(255,255,255,0.32), rgba(0,77,90,0.95), rgba(255,255,255,0.18));
            filter: drop-shadow(0 0 10px rgba(0,77,90,0.55));
        }

        /* Common "page header" blocks used across menus */
        .page-header{
            background: linear-gradient(135deg, rgba(0,92,108,1), rgba(0,77,90,1)) !important;
        }

        /* Glowing border utility + apply to common containers */
        .container-master,
        .dashboard-admin .container{
            position: relative;
            isolation: isolate;
        }
        .container-master::before,
        .dashboard-admin .container::before{
            content:"";
            position:absolute;
            inset:0;
            border-radius: inherit;
            padding:1px;
            background: linear-gradient(135deg,
                rgba(255,255,255,0.28),
                rgba(0,77,90,0.95),
                rgba(255,255,255,0.14)
            );
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events:none;
            filter: drop-shadow(0 0 14px rgba(0,77,90,0.35));
            z-index:-1;
        }

        /* Primary button styling (glow line + subtle gradient) */
        .btn.btn-primary{
            background: linear-gradient(180deg, var(--sinida-accent-2), var(--sinida-accent)) !important;
            border: none !important;
            box-shadow: 0 14px 34px rgba(0,0,0,0.40) !important;
            position: relative;
            isolation: isolate;
        }
        .btn.btn-primary::before{
            content:"";
            position:absolute;
            inset:0;
            border-radius: inherit;
            padding:1px;
            background: linear-gradient(135deg,
                rgba(255,255,255,0.40),
                rgba(0,77,90,0.95),
                rgba(255,255,255,0.20)
            );
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events:none;
            opacity:0.85;
            filter: drop-shadow(0 0 12px rgba(0,77,90,0.55));
            z-index:-1;
        }
        .btn.btn-primary:hover{
            filter: brightness(1.06);
            box-shadow: 0 18px 48px rgba(0,0,0,0.50) !important;
        }

        /* Glow button variants for preview actions (keep Bootstrap color semantics) */
        .btn.btn-glow{
            border: none !important;
            box-shadow: 0 14px 34px rgba(0,0,0,0.40) !important;
            position: relative;
            isolation: isolate;
        }
        .btn.btn-glow::before{
            content:"";
            position:absolute;
            inset:0;
            border-radius: inherit;
            padding:1px;
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events:none;
            opacity:0.9;
            z-index:-1;
        }
        .btn.btn-danger.btn-glow{
            background: linear-gradient(180deg, rgba(var(--bs-danger-rgb), 0.92), rgba(var(--bs-danger-rgb), 1)) !important;
        }
        .btn.btn-danger.btn-glow::before{
            background: linear-gradient(135deg, rgba(255,255,255,0.45), rgba(var(--bs-danger-rgb), 1), rgba(255,255,255,0.20));
            filter: drop-shadow(0 0 12px rgba(var(--bs-danger-rgb), 0.55));
        }
        .btn.btn-secondary.btn-glow{
            background: linear-gradient(180deg, rgba(var(--bs-secondary-rgb), 0.92), rgba(var(--bs-secondary-rgb), 1)) !important;
        }
        .btn.btn-secondary.btn-glow::before{
            background: linear-gradient(135deg, rgba(255,255,255,0.38), rgba(var(--bs-secondary-rgb), 1), rgba(255,255,255,0.18));
            filter: drop-shadow(0 0 12px rgba(var(--bs-secondary-rgb), 0.45));
        }
        .btn.btn-glow:hover{
            filter: brightness(1.06);
            box-shadow: 0 18px 48px rgba(0,0,0,0.50) !important;
        }

        /* Dashboard blocks override (many pages embed their own CSS) */
        body .dashboard-admin{
            background:
                radial-gradient(900px circle at 18% 18%, rgba(0,77,90,0.55), transparent 58%),
                radial-gradient(750px circle at 82% 25%, rgba(0,77,90,0.35), transparent 55%),
                radial-gradient(650px circle at 50% 110%, rgba(255,255,255,0.08), transparent 55%),
                linear-gradient(145deg, var(--sinida-bg-1), var(--sinida-accent) 55%, var(--sinida-bg-2)) !important;
            color: var(--sinida-text) !important;
        }
        body .dashboard-admin::before{
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px) !important;
            background-size: 3px 3px !important;
        }
    </style>
</head>
<body class="{{ $bodyClass ?? '' }}">
    @if(!isset($hideNavbar) || !$hideNavbar)
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">SINIDA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Master Data</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('siswa.index') }}">Siswa</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.index') }}">Guru</a></li>
                            <li><a class="dropdown-item" href="{{ route('kelas.index') }}">Kelas</a></li>
                            <li><a class="dropdown-item" href="{{ route('mapel.index') }}">Mata Pelajaran</a></li>
                            <li><a class="dropdown-item" href="{{ route('jadwal.index') }}">Jadwal</a></li>
                        </ul>
                    </li>
                    @endif

                    @if(auth()->user()->isGuru())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Proses</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('absensi.index') }}">Absensi</a></li>
                            <li><a class="dropdown-item" href="{{ route('penilaian.index') }}">Penilaian</a></li>
                        </ul>
                    </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Laporan</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('reports.rekap_absensi') }}">Rekap Absensi</a></li>
                            <li><a class="dropdown-item" href="{{ route('reports.rekap_nilai') }}">Rekap Nilai</a></li>
                            <li><a class="dropdown-item" href="{{ route('reports.transkrip_nilai') }}">Transkrip Nilai</a></li>
                            <li><a class="dropdown-item" href="{{ route('reports.jadwal_lengkap') }}">Jadwal Lengkap</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3">{{ auth()->user()->NAMA_USR ?? auth()->user()->EMAIL }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>
    @endif
    @if(isset($fullWidth) && $fullWidth)
    <div class="container-fluid p-0">
    @else
    <div class="container">
    @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
