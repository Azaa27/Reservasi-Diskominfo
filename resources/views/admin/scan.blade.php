@extends('admin.layouts.app')

@section('title', 'Scan QR')

@section('content')
<div class="container text-center mb-5">
    <div class="card shadow-lg p-4"
        style="max-width: 520px; margin: auto; border-radius: 20px; background: linear-gradient(135deg, #f8f9fa, #eef3ff);">
        <div class="mb-3">
            <i class="bi bi-qr-code-scan text-primary" style="font-size: 3rem;"></i>
        </div>
        <h3 class="fw-bold mb-2 text-primary">Scan Tiket Reservasi</h3>
        <p class="text-muted">Arahkan kamera ke QR Code tiket Anda untuk validasi</p>

        <!-- Tempat tampil QR Scanner -->
        <div id="reader" class="qr-box shadow-sm"></div>

        <!-- Hasil scan -->
        <div id="result" class="mt-3"></div>
    </div>
</div>

<!-- Library html5-qrcode -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    function onScanSuccess(decodedText, decodedResult) {
        document.getElementById('result').innerHTML =
            `<div class="alert alert-success shadow-sm mt-3" style="border-radius:12px;">
                ✅ QR Terdeteksi: <strong>${decodedText}</strong>
            </div>`;

        if (decodedText.startsWith("http")) {
            window.location.href = decodedText;
        } else {
            window.location.href = "/reservasi/validasi/" + encodeURIComponent(decodedText);
        }
    }

    function onScanFailure(error) {
        console.warn(`Scan error: ${error}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", {
            fps: 10,
            qrbox: 250
        }
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);

</script>

<style>
    /* Styling QR Box */
    .qr-box {
        width: 100%;
        max-width: 400px;
        margin: auto;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        border: 3px solid #334eac;
        box-shadow: 0 6px 20px rgba(51, 78, 172, 0.2);
    }

    @keyframes scan-line {
        0% {
            top: 0;
        }

        100% {
            top: 100%;
        }
    }

    #reader video {
        border-radius: 12px;
    }

    #reader button {
        background-color: #334eac !important;
        color: #fff !important;
        border-radius: 10px !important;
        padding: 6px 16px !important;
        border: none !important;
        font-weight: 500;
        margin-top: 2%;
        transition: all 0.3s ease;
        margin-bottom: 5%;
    }

    #reader button:hover {
        background-color: #253c7a !important;
    }

    #reader select {
        border-radius: 10px;
        padding: 5px;
    }

</style>
@endsection
