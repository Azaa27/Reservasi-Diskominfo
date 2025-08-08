<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Diskominfo</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;600;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=calendar_month" />
    <style>
        body { font-family: 'Poppins', 'Inter', 'Nunito Sans', Arial, sans-serif; }
        .agenda-navbar {
            background: #A020F0;
            border-radius: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            min-height: 120px;
            display: flex;
            align-items: center;
            padding-top: 28px;
            padding-bottom: 28px;
            padding-left: 0;
            padding-right: 0;
            box-sizing: border-box;
        }
        .agenda-navbar-title {
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1.1;
        }
        .agenda-navbar-sub {
            font-size: 0.98rem;
            opacity: 0.92;
            margin-top: 4px;
        }
        .agenda-navbar-btn {
            background: #fff;
            color: #2563EB;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 12px;
            padding: 10px 28px;
            box-shadow: 0 2px 8px rgba(37,99,235,0.10);
            transition: background 0.2s, color 0.2s;
        }
        .agenda-navbar-btn:hover {
            background: #e8f0fe;
            color: #1d4ed8;
        }
        @media (max-width: 640px) {
            .agenda-navbar-title { font-size: 1.2rem; }
            .agenda-navbar-sub { font-size: 0.85rem; }
            .agenda-navbar-btn { font-size: 0.95rem; padding: 8px 16px; border-radius: 10px; }
            .agenda-navbar {
                min-height: 80px;
                height: auto;
                flex-direction: column;
                align-items: stretch;
                padding: 18px 0.5rem 18px 0.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F4F6FA] text-gray-800">
    <nav class="agenda-navbar w-full flex flex-col sm:flex-row items-center justify-between px-2 sm:px-8 md:px-16 lg:px-24 xl:px-32 z-50">
        <div class="flex items-center gap-4 sm:gap-6 w-full sm:w-auto justify-center sm:justify-start pl-2 sm:pl-6 md:pl-10 lg:pl-16 xl:pl-24">
            <span class="inline-flex items-center justify-center bg-white bg-opacity-10 rounded-lg p-4">
                <span class="material-symbols-outlined" style="font-size:2.5rem; color:white;">calendar_month</span>
            </span>
            <div class="flex flex-col leading-tight text-white">
                <span class="agenda-navbar-title">AGENDA DISKOMINFO CIAMIS</span>
                <span class="agenda-navbar-sub">Dinas Komunikasi dan Informatika Kabupaten Ciamis</span>
            </div>
        </div>
        <!-- Tombol di bawah pada mobile -->
        <div class="w-full flex justify-center mt-3 sm:hidden">
            <a href="{{ route('reservasi.create') }}" class="agenda-navbar-btn w-full max-w-xs text-center">+ Ajukan Reservasi</a>
        </div>
        <!-- Tombol di kanan pada desktop -->
        <div class="hidden sm:flex pl-0 sm:pl-2 md:pl-4 lg:pl-8 xl:pl-12 pr-2 sm:pr-6 md:pr-10 lg:pr-16 xl:pr-24">
            <a href="{{ route('reservasi.create') }}" class="agenda-navbar-btn">+ Ajukan Reservasi</a>
        </div>
    </nav>
    <div class="h-[80px] sm:h-[120px]"></div>
    <main class="w-full flex flex-col items-center px-2">
        @yield('content')
    </main>
    <footer class="footer">
      <p class="footer-text">© 2025 Diskominfo Kabupaten Ciamis. Hak Cipta Dilindungi.</p>
    </footer>
    <style>
    .footer {
      background-color: #1f2937;
      color: white;
      text-align: center;
      padding: 20px 0 20px 0;
      margin-top: 85px;
      font-family: 'Segoe UI', sans-serif;
      font-size: 14px;
      position: relative;
      bottom: 0;
      width: 100%;
    }
    .footer-text {
      font-size: 14px;
    }
    @media (max-width: 900px) {
      .footer-text { font-size: 13px; }
    }
    @media (max-width: 640px) {
      .footer-text { font-size: 12px; }
    }
    @media (max-width: 480px) {
      .footer-text { font-size: 11px; }
    }
    </style>
    @stack('scripts')
    @yield('scripts')
</body>
</html>