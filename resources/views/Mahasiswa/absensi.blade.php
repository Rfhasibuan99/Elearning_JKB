@extends('Mahasiswa.layout.template')

@section('content')
<style>
    @keyframes slide-in-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-in-up {
        animation: slide-in-up 0.7s ease-out forwards;
    }
    
    @keyframes scale-in {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-scale-in {
        animation: scale-in 0.6s ease-out 0.2s forwards;
    }
    
    @keyframes pulse-result {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    .animate-pulse-result {
        animation: pulse-result 1.5s ease-in-out infinite;
    }

    @keyframes loading-dots {
        0%, 20% { opacity: 0; }
        40% { opacity: 1; }
        100% { opacity: 0; }
    }
    .loading-text .loading-dot:nth-child(1) {
        animation: loading-dots 1s infinite;
    }
    .loading-text .loading-dot:nth-child(2) {
        animation: loading-dots 1s infinite 0.2s;
    }
    .loading-text .loading-dot:nth-child(3) {
        animation: loading-dots 1s infinite 0.4s;
    }

    #qr-reader video {
        display: block;
        margin: 0 auto !important;
        object-fit: cover !important;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="p-4 flex items-center justify-center min-vh-100 bg-light">
    <div class="w-100" style="max-width: 950px;">
        <div class="bg-white rounded-3 shadow-lg p-4 p-md-5 border-top border-4 border-info animate-slide-in-up">
            
            <div class="d-flex flex-column align-items-center justify-content-center mb-4 text-center">
                <img src="{{ asset('images/Logo-pnc.png') }}" alt="Logo" class="mb-3 animate-scale-in" style="height: 64px; width: 64px;">
                <h1 class="h3 font-weight-bold text-dark mb-1 animate-slide-in-up" style="animation-delay: 0.2s;">
                    Pemindai Absensi QR & GPS
                </h1>
                <p class="text-muted small m-0 animate-slide-in-up" style="animation-delay: 0.4s;">
                    Sistem akan memverifikasi QR Code beserta lokasi terkini Anda di lingkungan kampus.
                </p>
            </div>

            <div class="row g-4 align-items-center mt-2">
                
                <div class="col-md-6 order-md-1">
                    <div id="qr-reader-container" class="position-relative w-100 mx-auto p-3 border rounded bg-light d-flex align-items-center justify-content-center animate-slide-in-up" style="max-width: 380px; min-height: 280px; animation-delay: 0.6s;">
                        <div id="qr-reader" class="overflow-hidden rounded w-100"></div>
                        <div id="qr-reader-message" class="position-absolute inset-0 d-flex align-items-center justify-content-center bg-white bg-opacity-75 z-index-10 transition-opacity" style="top:0; left:0; right:0; bottom:0;">
                            <p class="h6 text-secondary font-weight-normal loading-text">Memuat kamera<span class="loading-dot">.</span><span class="loading-dot">.</span><span class="loading-dot">.</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 order-md-2 animate-slide-in-up" style="animation-delay: 0.7s;">
                    <div class="p-4 rounded-3 border bg-light h-100">
                        <h5 class="fw-bold text-secondary border-bottom pb-2 mb-3">
                            <i class="fas fa-user-grad me-2 text-info"></i>Informasi Mahasiswa
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless m-0 fs-6">
                                <tr>
                                    <td class="text-muted fw-bold" style="width: 130px; padding: 8px 0;">Nama Lengkap</td>
                                    <td class="text-dark fw-semibold" style="padding: 8px 0;">: {{ Auth::user()->mahasiswa->nama_mahasiswa }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-bold" style="padding: 8px 0;">NPM / NIM</td>
                                    <td class="text-dark fw-semibold" style="padding: 8px 0;">: {{ Auth::user()->mahasiswa->nim ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-bold" style="padding: 8px 0;">Program Studi</td>
                                    <td class="text-dark fw-semibold" style="padding: 8px 0;">: {{ Auth::user()->mahasiswa->prodi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-bold" style="padding: 8px 0;">Kelas</td>
                                    <td class="text-dark fw-semibold" style="padding: 8px 0;">: <span class="badge bg-info text-white px-2 py-1">{{ Auth::user()->mahasiswa->kelas ?? '-' }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div id="qr-reader-results" class="mt-4 flex flex-col align-items-center justify-content-center animate-slide-in-up" style="animation-delay: 0.8s; min-height: 80px;">
                <div id="result-message" class="w-100 mx-auto" style="max-width: 760px;"></div>
                <button id="rescan-button" class="btn btn-info text-white font-weight-bold rounded-pill shadow mt-3 px-4 py-2 d-none transform hover:scale-105">
                    <i class="fas fa-redo-alt mr-2"></i> Scan Ulang
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const qrReaderMessageDiv = document.getElementById('qr-reader-message');
        const resultMessageDiv = document.getElementById('result-message');
        const rescanButton = document.getElementById('rescan-button');
        const html5QrCode = new Html5Qrcode("qr-reader");

        const config = {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            supportedScanFormats: [Html5QrcodeSupportedFormats.QR_CODE],
        };

        const startScanner = () => {
            qrReaderMessageDiv.classList.remove('d-none');
            
            html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
                .then(() => {
                    qrReaderMessageDiv.classList.add('d-none');
                    rescanButton.classList.add('d-none');
                })
                .catch((err) => {
                    console.error(err);
                    qrReaderMessageDiv.innerHTML = `<p class="text-danger font-weight-bold small p-2">Gagal mengakses kamera. Pastikan Anda memberikan izin.</p>`;
                    qrReaderMessageDiv.classList.remove('d-none');
                });
        }
        
        const qrCodeSuccessCallback = (decodedText, decodedResult) => {
            html5QrCode.stop().then(() => {
                
                resultMessageDiv.innerHTML = `<div class="p-3 bg-light border text-secondary rounded shadow-sm">
                                                <i class="fas fa-spinner fa-spin me-2"></i> Membaca lokasi koordinat GPS Anda...
                                              </div>`;

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;

                            fetch("{{ route('Mahasiswa.absensi.scan') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ 
                                    qr_code: decodedText,
                                    latitude: lat,
                                    longitude: lng
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                let messageHtml = '';
                                if (data.success) {
                                    messageHtml = `<div class="p-3 bg-success bg-opacity-10 border border-success text-success rounded shadow-sm">
                                                        <i class="fas fa-check-circle text-success h3 mb-2"></i>
                                                        <p class="font-weight-bold m-0 animate-pulse-result">${data.message}</p>
                                                        <p class="text-muted small mt-2 mb-0">Mahasiswa: ${data.mahasiswa.nama_mahasiswa} (${data.mahasiswa.nim})</p>
                                                    </div>`;
                                } else {
                                    messageHtml = `<div class="p-3 bg-danger bg-opacity-10 border border-danger text-danger rounded shadow-sm">
                                                        <i class="fas fa-exclamation-triangle text-danger h3 mb-2"></i>
                                                        <p class="font-weight-bold m-0">${data.message}</p>
                                                    </div>`;
                                }
                                resultMessageDiv.innerHTML = messageHtml;
                                rescanButton.classList.remove('d-none');
                            })
                            .catch(error => {
                                console.error(error);
                                resultMessageDiv.innerHTML = `<div class="p-3 bg-danger bg-opacity-10 border border-danger text-danger rounded shadow-sm">
                                                                <i class="fas fa-exclamation-triangle text-danger h3 mb-2"></i>
                                                                <p class="font-weight-bold m-0">Terjadi kesalahan transmisi data ke server.</p>
                                                              </div>`;
                                rescanButton.classList.remove('d-none');
                            });
                        },
                        (error) => {
                            let errorGpsMsg = 'Gagal memverifikasi lokasi. Pastikan GPS perangkat aktif dan izin lokasi diizinkan.';
                            if (error.code == error.PERMISSION_DENIED) {
                                errorGpsMsg = 'Absensi dibatalkan! Anda wajib mengizinkan akses lokasi (GPS) pada browser.';
                            }
                            resultMessageDiv.innerHTML = `<div class="p-3 bg-danger bg-opacity-10 border border-danger text-danger rounded shadow-sm">
                                                            <i class="fas fa-map-marker-alt text-danger h3 mb-2"></i>
                                                            <p class="font-weight-bold m-0">${errorGpsMsg}</p>
                                                          </div>`;
                            rescanButton.classList.remove('d-none');
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                } else {
                    resultMessageDiv.innerHTML = `<div class="p-3 bg-danger bg-opacity-10 border border-danger text-danger rounded shadow-sm">
                                                    <p class="font-weight-bold m-0">Browser Anda tidak mendukung fitur pelacakan Geolocation.</p>
                                                  </div>`;
                    rescanButton.classList.remove('d-none');
                }

            }).catch(err => {
                console.error(err);
            });
        };
        
        startScanner();
        
        rescanButton.addEventListener('click', () => {
            resultMessageDiv.innerHTML = '';
            startScanner();
        });
    });
</script>
@endsection