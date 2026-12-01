<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskMate')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=bricolage-grotesque:700,800">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/taskmate-ui.css') }}?v={{ @filemtime(public_path('css/taskmate-ui.css')) }}">
</head>
<body class="tm-auth">
    <div class="tm-login">
        <aside class="tm-brand">
            <a class="tm-wordmark" href="{{ url('/') }}">
                <span class="tm-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                </span>
                TaskMate
            </a>

            <div class="tm-stack" aria-hidden="true">
                <div class="tm-card" style="--r:-2deg; --x:0px; --d:.1s">
                    <span class="tm-box"></span>
                    <div class="tm-card__body">
                        <p class="tm-card__title">Laporan Praktikum Jaringan</p>
                        <p class="tm-card__meta">Hari ini, 23.59</p>
                    </div>
                    <span class="tm-chip tm-chip--soon">Besok</span>
                </div>
                <div class="tm-card" style="--r:1.5deg; --x:28px; --d:.25s">
                    <span class="tm-box"></span>
                    <div class="tm-card__body">
                        <p class="tm-card__title">Tugas Pemrograman Lanjut</p>
                        <p class="tm-card__meta">Jumat, 15.00</p>
                    </div>
                    <span class="tm-chip tm-chip--soon">3 hari</span>
                </div>
                <div class="tm-card tm-card--done" style="--r:-1deg; --x:8px; --d:.4s">
                    <span class="tm-box">
                        <svg viewBox="0 0 24 24"><path pathLength="1" d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    </span>
                    <div class="tm-card__body">
                        <p class="tm-card__title">Baca Bab 5 Basis Data</p>
                        <p class="tm-card__meta">Selesai</p>
                    </div>
                    <span class="tm-chip tm-chip--done">Selesai</span>
                </div>
            </div>

            <div>
                <h2 class="tm-headline">Tugas kuliah rapi, deadline tidak terlewat.</h2>
                <p class="tm-lead">Catat tugas, atur prioritas, dan tandai selesai dalam satu tempat.</p>
            </div>
        </aside>

        <section class="tm-pane">
            <div class="tm-form">
                @yield('form')
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('.tm-toggle').forEach(function (btn) {
            var input = document.getElementById(btn.dataset.target);
            if (!input) return;
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            });
        });
    </script>
</body>
</html>