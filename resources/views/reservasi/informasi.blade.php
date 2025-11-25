@push('styles')
<style>
    .informasi-card-modern {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px 0 rgba(37, 99, 235, 0.08);
        padding: 1.5rem 1.5rem 1.2rem 1.5rem;
        width: 100%;
        max-width: 500px;
        min-width: 0;
        min-height: 0;
        margin: 0 auto 2rem auto;
        box-sizing: border-box;
    }

    .informasi-card-modern-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        margin-bottom: 1.5rem;
    }

    .informasi-card-modern-list {
        font-size: 1rem;
        color: #22223B;
        margin-bottom: 1.5rem;
    }

    .informasi-card-modern-list strong {
        font-weight: 600;
    }

    .informasi-card-modern-note {
        background: #e8f0fe;
        color: #2563EB;
        border-radius: 10px;
        padding: 0.8rem 1rem;
        margin-bottom: 1.2rem;
        font-size: 1rem;
    }

    .informasi-card-modern-kategori {
        margin-top: 1.5rem;
    }

    .informasi-card-modern-kategori-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .informasi-card-modern-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }

    .informasi-dot-blue {
        background: #2563EB;
    }

    .informasi-dot-red {
        background: #E11D48;
    }

    .informasi-dot-green {
        background: #059669;
    }

    .informasi-dot-purple {
        background: #A855F7;
    }

    .informasi-dot-orange {
        background: #F59E42;
    }

    @media (max-width: 900px) {
        .informasi-card-modern {
            max-width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 700px) {
        .informasi-card-modern {
            padding: 1rem 0.7rem 1rem 0.7rem;
            min-height: 0;
            border-radius: 10px;
            max-width: 98vw;
            min-width: 0;
            margin-left: auto;
            margin-right: auto;
            box-sizing: border-box;
        }

        .informasi-card-modern-title {
            font-size: 1.35rem;
        }

        .informasi-card-modern-list {
            font-size: 1rem;
        }

        .informasi-card-modern-note {
            font-size: 1rem;
            padding: 0.8rem 1rem;
        }

        .informasi-card-modern-kategori-title {
            font-size: 1.05rem;
        }

        .informasi-card-modern-dot {
            width: 12px;
            height: 12px;
            margin-right: 6px;
        }
    }

    @media (max-width: 480px) {
        .informasi-card-modern {
            padding: 0.5rem 0.1rem 0.5rem 0.1rem;
            border-radius: 7px;
            max-width: 99vw;
            min-width: 0;
            margin-left: auto;
            margin-right: auto;
            box-sizing: border-box;
        }

        .informasi-card-modern-title {
            font-size: 1.15rem;
            margin-bottom: 0.7rem;
            word-break: break-word;
            line-height: 1.2;
        }

        .informasi-card-modern-list {
            font-size: 1rem;
            word-break: break-word;
            line-height: 1.5;
        }

        .informasi-card-modern-note {
            font-size: 1rem;
            padding: 0.8rem 1rem;
            word-break: break-word;
        }

        .informasi-card-modern-kategori-title {
            font-size: 1.05rem;
            word-break: break-word;
        }

        .informasi-card-modern-dot {
            width: 12px;
            height: 12px;
            margin-right: 6px;
        }

        .informasi-card-modern-kategori ul,
        .informasi-card-modern-list ol {
            padding-left: 0;
            margin-left: 0;
            word-break: break-word;
        }

        .informasi-card-modern-list ol>li,
        .informasi-card-modern-kategori ul>li {
            padding-left: 0.5rem !important;
            text-indent: -0.5rem !important;
            margin-bottom: 0.3rem !important;
            word-break: break-word;
        }
    }

</style>
@endpush

<div class="informasi-card-modern">
    <div class="informasi-card-modern-title"
        style="font-size:1.35rem; margin-bottom:1.1rem; border-radius: 10px; padding: 10px; padding-left:0.7rem; padding-right:0.7rem; text-align:left; color: #2940d3; background:#e8f0fe; font-weight: bold;">
        Informasi</div>
    <div class="informasi-card-modern-list"
        style="padding-left:0.7rem; padding-right:0.7rem; text-align:left;">
        <strong style="font-size:1rem;">Cara Mengajukan Reservasi</strong>
        <ol
            style="padding-left:0; margin-left:0; margin-top:0.4rem; margin-bottom:1.1rem; font-size:0.98rem; line-height:1.6; list-style-position:inside;">
            <li style="margin-left:0; padding-left:1.1rem; text-indent:-1.1rem;">Klik tombol "Ajukan Reservasi" di
                bagian atas halaman.</li>
            <li style="margin-left:0; padding-left:1.1rem; text-indent:-1.1rem;">Isi formulir dengan lengkap (nama
                lengkap, instansi, alamat email, no. whatsApp, keperluan).</li>
            <li style="margin-left:0; padding-left:1.1rem; text-indent:-1.1rem;">Upload surat dinas (PDF).</li>
            <li style="margin-left:0; padding-left:1.1rem; text-indent:-1.1rem;">Klik "Kirim" untuk mengirimkan
                permohonan.</li>
            <li style="margin-left:0; padding-left:1.1rem; text-indent:-1.1rem;">Cek tiket anda di aplikasi secara berkala.</li>
            <li style="margin-left:0; padding-left:1.1rem; text-indent:-1.1rem;">Simpan no tiket untuk mencari dan mengecek tiket anda, serta untuk menulis feedback.</li>
        </ol>
        <div class="informasi-card-modern-note"
            style="background:#e8f0fe; color:#2563EB; border-radius:10px; padding:0.7rem 1rem; margin-top:1rem; font-size:0.98rem; margin-left:-0.7rem; margin-right:-0.7rem; text-align:justify; line-height: 25px;">
            <strong>Catatan Penting:</strong><br>
            Pengajuan reservasi akan diproses dalam waktu 1x24 jam kerja. Harap ajukan reservasi minimal 3 hari sebelum
            tanggal kegiatan.
        </div>
    </div>
</div>
