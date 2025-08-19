<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8" />
    <title>Reservasi DISKOMINFO</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="{{ asset('css/layouts.app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/calender.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts.app.responsive.css') }}">

    <!-- Fontawesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

</head>

<body>
    <!-- Move to up button -->
    <div class="scroll-button">
        <a href="#home"><i class="fas fa-arrow-up"></i></a>
    </div>
    <!-- navgaition menu -->
    <nav>
        <div class="navbar">
            <div class="logo"><a href="#">
                    <img src="{{ asset('images/logo.png') }}" alt="">
                </a></div>
            <!-- <ul class="menu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang Kami</a></li>
                <li><a href="#services">Layanan</a></li>
                <li><a href="#contact">Kontak</a></li>
                <div class="cancel-btn">
                    <i class="fas fa-times"></i>
                </div>
            </ul> -->
            <div class="media-icons">
                <a href="https://web.facebook.com/diskominfociamis"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/diskominfo_cms?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                <div class="login">
                    <a href="{{ route('admin.login') }}" class="btn btn-outline-light">LogIn</a>
                </div>
            </div>
        </div>
        <!-- <div class="menu-btn">
            <i class="fas fa-bars"></i>
        </div> -->
    </nav>

    <!-- Home Section Start -->
    <section class="home" id="home">
        <div class="home-content">
            <div class="text">
                <div class="text-one">Selamat Datang di</div>
                <div class="text-two">Dinas Komunikasi dan Informatika</div>
                <div class="text-three">Kabupaten Ciamis</div>
            </div>
            <div class="button">
                <a href="{{ route('reservasi.create') }}" class="agenda-navbar-btn">+ Ajukan Kunjungan</a>
                <form method="GET" action="{{ route('search.ticket') }}" class="search-form" autocomplete="off"
                    target="_blank" onsubmit="return validateSearch()">
                    <input type="text" id="searchInput" name="q" value="{{ request('q') }}"
                        placeholder="Cari tiket (Nama Lengkap)" class="search-input">
                    <button type="submit" class="search-button">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- About Section Start -->
    <section class="about" id="about">
        <div class="title"><span>Informasi Umum</span></div>
        <div class="content">
            <div class="boxes">
                <div class="box">
                    <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="topic">Total Agenda</div>
                    <p>{{ $totalAgendas }}</p>
                </div>
                <div class="box">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <div class="topic">Total Pegawai</div>
                    <p>{{ $totalPegawai }}</p>
                </div>
                <div class="box">
                    <div class="icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="topic">Total Reservasi</div>
                    <p>{{ $totalReservations }}</p>
                </div>
                <div class="waktuPelayanan">
                    <h1>Waktu Pelayanan</h1>
                    <table>
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Buka</th>
                                <th>Tutup</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Senin</td>
                                <td>09.00</td>
                                <td>15.00</td>
                            </tr>
                            <tr>
                                <td>Selasa</td>
                                <td>09.00</td>
                                <td>15.00</td>
                            </tr>
                            <tr>
                                <td>Rabu</td>
                                <td>09.00</td>
                                <td>15.00</td>
                            </tr>
                            <tr>
                                <td>Kamis</td>
                                <td>09.00</td>
                                <td>15.00</td>
                            </tr>
                            <tr>
                                <td>Jumat</td>
                                <td>09.00</td>
                                <td>15.00</td>
                            </tr>
                            <tr>
                                <td>Sabtu & Minggu</td>
                                <td>Tutup</td>
                                <td>Tutup</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="informasi">
                <div class="box">
                    @include('reservasi.informasi')
                </div>
            </div>
        </div>
    </section>

    <!-- My Services Section Start -->
    <section class="services" id="services">
        <div class="content">
            <div class="title"><span>Layanan</span></div>
            <div class="boxes">
                <div class="box">
                    <div class="icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="topic">Pengajuan Domain</div>
                    <p>Ajukan pendaftaran domain resmi untuk instansi atau organisasi Anda melalui layanan kami dengan
                        proses mudah dan cepat.
                    </p>
                </div>
                <div class="box">
                    <div class="icon">
                        <i class="fas fa-file-code"></i>
                    </div>
                    <div class="topic">Pengajuan Aplikasi</div>
                    <p>Dapatkan bantuan dalam pembuatan dan pengembangan aplikasi sesuai kebutuhan instansi Anda, dari
                        perencanaan hingga implementasi.
                    </p>
                </div>
                <div class="box">
                    <div class="icon">
                        <i class="fas fa-pen-fancy"></i>
                    </div>
                    <div class="topic">Tanda Tangan Elektronik</div>
                    <p>Gunakan layanan tanda tangan elektronik resmi untuk mempermudah validasi dokumen secara digital
                        yang aman dan sah secara hukum.
                    </p>
                </div>
                <div class="box">
                    <div class="icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="topic">Publik Online</div>
                    <p>
                        Sediakan informasi dan pengumuman resmi kepada masyarakat melalui platform publik online yang
                        mudah diakses kapan saja.
                    </p>
                </div>
                <div class="box">
                    <div class="icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="topic">Pengaduan Masyarakat</div>
                    <p>Salurkan aspirasi, keluhan, atau saran Anda melalui sistem pengaduan yang transparan dan
                        responsif dari pemerintah daerah.
                    </p>
                </div>
                <div class="box">
                    <div class="icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="topic">Informasi Publik</div>
                    <p>Akses berbagai informasi publik yang tersedia secara terbuka untuk meningkatkan transparansi dan
                        pelayanan kepada masyarakat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Me section Start -->
    <section class="contact" id="contact">
        <div class="content">
            <div class="left">
                <div class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </div>
                <div class="info">
                    <p><i class="fa-solid fa-briefcase"></i> Dinas Komunikasi dan Informatika</p>
                    <p><i class="fa-solid fa-location-dot"></i> Jl. Jend. Sudirman No.220, Sindangrasa, Ciamis - (0265)
                        773000</p>
                    <p><i class="fa-solid fa-envelope"></i> diskominfo@ciamiskab.go.id</p>
                    <p><i class="fa-solid fa-globe"></i> https://diskominfo.ciamiskab.go.id</p>
                </div>
            </div>
            <div class="right">
                <div class="sosmed">
                    <div class="social-icons" data-aos="zoom-in" data-aos-duration="1000">
                        <h1>Ikuti Kami :</h1>
                        <a href="https://web.facebook.com/diskominfociamis"><i class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.instagram.com/diskominfo_cms?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fa-brands fa-instagram"></i></a>
                        <a href=""><i class="fa-brands fa-tiktok"></i></a>
                        <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                        <a href=""><i class="fa-brands fa-whatsapp"></i></a>
                        <a href=""><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <!-- <div class="title"><span>Kontak Kami</span></div>
            <div class="text">
                <div class="topic">Have Any Project?</div>
                <p>Kami siap membantu Anda mendapatkan informasi, panduan, atau melakukan reservasi layanan di Dinas
                    Komunikasi dan Informatika Kabupaten Ciamis. Silakan hubungi kami melalui tombol di bawah, dan tim
                    kami akan merespons dengan cepat dan profesional.</p>
                <div class="button">
                    <button>Let's Chat</button>
                </div>
            </div> -->
        </div>
    </section>

    <!-- Link JS -->
    <script src="{{ asset('js/layouts.app.js') }}"></script>
    <script>
        function validateSearch() {
            const input = document.getElementById('searchInput').value.trim();
            if (input === '') {
                alert('Masukkan nama atau nomor HP');
                return false; // mencegah submit
            }
            return true; // lanjut submit
        }

        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    // konfigurasi...
                });
                calendar.render();
            } else {
                console.error('#calendar element not found');
            }
        });

    </script>
</body>

</html>
