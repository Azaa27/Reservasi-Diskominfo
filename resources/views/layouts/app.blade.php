<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8" />
    <title>Reservasi DISKOMINFO</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-2.png') }}">

    <!-- Link CSS -->
    <link rel="stylesheet" href="{{ asset('css/layouts.app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/calender.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts.app.responsive.css') }}">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

</head>

<body>
    <!-- Scroll to top -->
    <div class="scroll-button">
        <a href="#home"><i class="fas fa-arrow-up"></i></a>
    </div>

    <!-- Navbar -->
    <nav>
        <div class="navbar">
            <div class="logo">
                <a href="#"><img src="{{ asset('images/logo.png') }}" alt="Logo"></a>
            </div>
            <div class="media-icons">
                <div class="login">
                    <a href="{{ route('admin.login') }}" class="btn btn-outline-light" target="blank">LogIn</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Home -->
    <section class="home" id="home">
        <div class="home-content">
            <div class="text">
                <div class="text-one">Selamat Datang di</div>
                <div class="text-two">Dinas Komunikasi dan Informatika</div>
                <div class="text-three">Kabupaten Ciamis</div>
            </div>

            <div class="form-card-container">
                <!-- Card Kunjungan + Pencarian Tiket -->
                <div class="card-box form-kunjungan-tiket">
                    <a href="{{ route('reservasi.create') }}" class="btn-card-kunjungan">+ Ajukan Kunjungan</a>
                    <a href="{{ route('pinjaman.create') }}" class="btn-card">+ Ajukan Pinjaman</a>
                    <form method="GET" action="{{ route('search.ticket') }}" class="search-form" autocomplete="off"
                        onsubmit="return validateSearch()">
                        <input type="text" id="searchInput" name="q" value="{{ request('q') }}"
                            placeholder="Cari tiket (No. Tiket)" class="search-input">
                        <button type="submit" class="search-button">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </div>

                <!-- Card Pinjaman + Feedback -->
                <div class="card-box form-pinjaman-feedback">
                    <h2>Feedback</h2>
                    <!-- Feedback -->
                    <div class="feedback-form">
                        <form action="{{ route('feedback.searchGuest') }}" method="GET" class="search-form">
                            <input type="text" name="q" class="search-input" autocomplete="off" required
                                placeholder="Masukkan No. Tiket" value="{{ request('q') }}">
                            <button type="submit" class="search-button">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </form>
                    </div>

                    @isset($reservation)
                    <!-- Jika ditemukan reservation -->
                    <div class="card feedback-detail">
                        <div class="card-body">
                            <h5 class="card-title">Detail Reservasi</h5>
                            <ul class="list-group mb-3">
                                <li class="list-group-item"><strong>Nama:</strong> {{ $reservation->name }}</li>
                                <li class="list-group-item"><strong>No. Tiket:</strong>
                                    {{ $reservation->ticket_number }}</li>
                                <li class="list-group-item"><strong>Status:</strong>
                                    @if($reservation->status === 'approved')
                                    <span class="text-success">Approved</span>
                                    @elseif($reservation->status === 'pending')
                                    <span class="text-warning">Pending</span>
                                    @elseif($reservation->status === 'rejected')
                                    <span class="text-danger">Rejected</span>
                                    @else
                                    <span class="text-muted">{{ ucfirst($reservation->status) }}</span>
                                    @endif
                                </li>
                            </ul>

                            @if($reservation->status === 'approved')
                            <h5 class="mt-3">Feedback</h5>
                            <form action="{{ route('feedback.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                                <input type="hidden" name="guest_id" value="{{ $reservation->guest_id ?? '' }}">

                                <div class="mb-3">
                                    <label for="feedback_text" class="form-label">Kritik dan Saran</label>
                                    <textarea name="feedback_text" id="feedback_text" rows="3" class="form-control"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating</label>
                                    <select name="rating" id="rating" class="form-select" required>
                                        <option value="">-- Pilih Rating --</option>
                                        <option value="1">1 - Sangat Buruk</option>
                                        <option value="2">2 - Buruk</option>
                                        <option value="3">3 - Cukup</option>
                                        <option value="4">4 - Baik</option>
                                        <option value="5">5 - Sangat Baik</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success">Kirim Feedback</button>
                            </form>
                            <div class="text-center mt-3">
                                <a href="{{ url('/') }}" class="btn btn-outline-secondary">← Kembali ke Beranda</a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endisset
                </div>
            </div>
        </div>
    </section>


    <!-- About -->
    <section class="about" id="about">
        <div class="title"><span>Informasi Umum</span></div>
        <div class="content">
            <div class="boxes">
                <div class="container swiper">
                    <div class="wrapper-about">
                        <div class="card-list swiper-wrapper">
                            <div class="card swiper-slide">
                                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                                <div class="topic">Jumlah Agenda</div>
                                <p>{{ $totalAgendas }}</p>
                            </div>
                            <div class="card swiper-slide">
                                <div class="icon"><i class="fa-solid fa-ticket"></i></div>
                                <div class="topic">Jumlah Reservasi</div>
                                <p>{{ $totalReservations }}</p>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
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
                                <td>15.30</td>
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
                <div class="box">@include('reservasi.informasi')</div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services" id="services">
        <div class="content">
            <div class="title"><span>Layanan</span></div>
            <div class="container swiper">
                <div class="wrapper-services">
                    <div class="card-list swiper-wrapper">
                        <div class="card swiper-slide">
                            <div class="icon"><i class="fas fa-globe"></i></div>
                            <div class="topic">Pengajuan Domain</div>
                            <p>Ajukan pendaftaran domain resmi instansi/organisasi Anda dengan mudah.</p>
                        </div>
                        <div class="card swiper-slide">
                            <div class="icon"><i class="fas fa-file-code"></i></div>
                            <div class="topic">Pengajuan Aplikasi</div>
                            <p>Bantuan pengembangan aplikasi sesuai kebutuhan instansi Anda.</p>
                        </div>
                        <div class="card swiper-slide">
                            <div class="icon"><i class="fas fa-pen-fancy"></i></div>
                            <div class="topic">Tanda Tangan Elektronik</div>
                            <p>Layanan tanda tangan elektronik resmi untuk dokumen digital sah.</p>
                        </div>
                        <div class="card swiper-slide">
                            <div class="icon"><i class="fas fa-bullhorn"></i></div>
                            <div class="topic">Publik Online</div>
                            <p>Informasi resmi pemerintah dapat diakses masyarakat kapan saja.</p>
                        </div>
                        <div class="card swiper-slide">
                            <div class="icon"><i class="fas fa-comments"></i></div>
                            <div class="topic">Pengaduan Masyarakat</div>
                            <p>Sampaikan aspirasi atau keluhan melalui sistem pengaduan online.</p>
                        </div>
                        <div class="card swiper-slide">
                            <div class="icon"><i class="fas fa-info-circle"></i></div>
                            <div class="topic">Informasi Publik</div>
                            <p>Akses informasi publik secara terbuka untuk transparansi layanan.</p>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="content">
            <div class="left">
                <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="Logo"></div>
                <div class="info">
                    <p><i class="fa-solid fa-briefcase"></i> Dinas Komunikasi dan Informatika</p>
                    <p><i class="fa-solid fa-location-dot"></i> Jl. Jend. Sudirman No.220, Ciamis - (0265) 773000</p>
                    <p><i class="fa-solid fa-envelope"></i> diskominfo@ciamiskab.go.id</p>
                    <a href="https://diskominfo.ciamiskab.go.id/" target="blank" style="color:black;">
                        <p><i class="fa-solid fa-globe"></i> diskominfo.ciamiskab.go.id</p>
                    </a>
                </div>
            </div>

            <div class="right">
                <div class="sosmed">
                    <h1>Ikuti Kami :</h1>
                    <div class="social-icons">
                        <a href="https://web.facebook.com/diskominfociamis" target="blank"><i
                                class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.instagram.com/diskominfo_cms" target="blank"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="" target="blank"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="" target="blank"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="" target="blank"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="" target="blank"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JS -->
    <script src="{{ asset('js/layouts.app.js') }}"></script>
    <script>
        function validateSearch() {
            const input = document.getElementById('searchInput').value.trim();
            if (input === '') {
                alert('Masukkan nama atau nomor HP');
                return false;
            }
            return true;
        }

        function closeAlert(element) {
            const alertBox = element.parentElement;
            alertBox.classList.add("fade-out");
            setTimeout(() => alertBox.style.display = "none", 400);
        }

    </script>

    @if(session('error') || session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("feedback").scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });

    </script>
    @endif

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        new Swiper(".wrapper-about", {
            loop: true,
            spaceBetween: 30,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 1
                },
                1024: {
                    slidesPerView: 2
                }
            },
        });

        new Swiper(".wrapper-services", {
            loop: true,
            spaceBetween: 30,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 1
                },
                1024: {
                    slidesPerView: 3
                }
            },
        });

    </script>

    @if(session('ticket_error'))
    <div id="errorModal" class="custom-modal">
        <div class="custom-modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 style="margin-bottom: 2%;">Pencarian Gagal</h2>
            <p>{{ session('ticket_error') }}</p>
            <button onclick="closeModal()" class="btn-ok">OK</button>
        </div>
    </div>
    @endif

    <script>
        function closeModal() {
            document.getElementById("errorModal").style.display = "none";
        }

    </script>
</body>

</html>
