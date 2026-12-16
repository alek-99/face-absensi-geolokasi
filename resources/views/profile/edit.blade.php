
@extends('layouts.guru')

@section('title', 'Profile')
@section('page_title', 'Profile')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h3 class="fw-bold mb-1">
                <i class="fas fa-user-circle text-success me-2"></i>
                Profile Guru
            </h3>
            <p class="text-secondary mb-0">
                Informasi akun, identitas digital, dan keamanan pengguna.
            </p>
        </div>

        <div class="col-md-5">
            <ol class="breadcrumb float-md-end mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('guru.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </div>
    </div>

    {{-- ID CARD DIGITAL --}}
    @if($guru)
    <div class="card card-dark card-outline shadow-sm mb-4">

        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3 class="card-title fw-bold">
                    <i class="fas fa-id-card me-2"></i>
                    Kartu Identitas Digital
                </h3>

                <button type="button" id="btn-download-card"
                    class="btn btn-success btn-sm">
                    <i class="fas fa-download me-1"></i>
                    Unduh ID Card
                </button>
            </div>
        </div>

        <div class="card-body bg-body-tertiary">

            <div class="text-center mb-3">
                <span class="text-secondary small">
                    <i class="fas fa-info-circle me-1"></i>
                    Klik kartu untuk melihat sisi belakang identitas Anda.
                </span>
            </div>

            {{-- FLIP CARD --}}
            <div class="mx-auto" style="max-width: 500px; perspective: 1200px;">

                <div id="id-card-flip"
                    class="position-relative"
                    style="width:100%; aspect-ratio:1.586 / 1; transform-style:preserve-3d; transition:transform .7s ease; cursor:pointer;">

                    {{-- DEPAN --}}
                    <div id="id-card-front"
                        class="position-absolute top-0 start-0 w-100 h-100 rounded-3 overflow-hidden shadow-lg p-3 p-sm-4 d-flex flex-column justify-content-between text-white"
                        style="background:linear-gradient(135deg,#065f46,#064e3b,#042f2e); backface-visibility:hidden; -webkit-backface-visibility:hidden;">

                        {{-- DECORATION --}}
                        <div class="position-absolute bottom-0 end-0 opacity-10 pe-none">
                            <img src="{{ asset('storage/images/logo.png') }}"
                                alt="Logo"
                                style="width:180px;">
                        </div>

                        {{-- HEADER --}}
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 position-relative">

                            <div class="d-flex align-items-center gap-2">

                                <div class="bg-white rounded p-1">
                                    <img src="{{ asset('storage/images/logo.png') }}"
                                        alt="Logo SIAFI"
                                        style="width:38px;height:38px;object-fit:contain;">
                                </div>

                                <div>
                                    <h6 class="fw-bold mb-0 text-white">
                                        SIAFI DIGITAL
                                    </h6>
                                    <small class="text-white-50">
                                        Kartu Identitas Pendidik
                                    </small>
                                </div>

                            </div>

                            <span class="badge text-bg-success border border-light px-3 py-2">
                                GURU
                            </span>

                        </div>

                        {{-- BIODATA --}}
                        <div class="d-flex align-items-center gap-3 position-relative my-auto">

                            <div class="rounded-2 p-1 flex-shrink-0"
                                style="width:22%;height:115px;background:rgba(255,255,255,.12);border:1px solid rgba(110,231,183,.4);">

                                <img src="{{ $guru->foto_profil ? asset('storage/' . $guru->foto_profil) : asset('images/default-avatar.png') }}"
                                    alt="Foto {{ $guru->nama }}"
                                    class="w-100 h-100 rounded-1 object-fit-cover">

                            </div>

                            <div class="min-w-0">

                                <small class="text-success fw-bold">
                                    NIP. {{ $guru->nip ?: '-' }}
                                </small>

                                <h5 class="fw-bold text-white my-1 text-break">
                                    {{ $guru->nama }}
                                </h5>

                                <span class="badge bg-light text-dark">
                                    {{ $guru->jenis_kelamin == 'Laki-laki' ? 'Laki-Laki' : 'Perempuan' }}
                                </span>

                                <div class="mt-2">
                                    <small class="text-white-50">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $guru->tempat_lahir ?: '-' }},
                                        {{ $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d M Y') : '-' }}
                                    </small>
                                </div>

                            </div>

                        </div>

                        {{-- FOOTER --}}
                        <div class="d-flex justify-content-between align-items-center border-top pt-2 position-relative">

                            <small class="text-white">
                                <i class="fas fa-phone me-1"></i>
                                {{ $guru->no_hp ?: '-' }}
                            </small>

                            <small class="text-white-50">
                                OFFICIAL PROFESSIONAL CARD
                            </small>

                        </div>

                    </div>

                    {{-- BELAKANG --}}
                    <div id="id-card-back"
                        class="position-absolute top-0 start-0 w-100 h-100 rounded-3 overflow-hidden shadow-lg p-3 p-sm-4 d-flex flex-column justify-content-between text-white"
                        style="background:linear-gradient(135deg,#0f172a,#064e3b,#0f172a);transform:rotateY(180deg);backface-visibility:hidden;-webkit-backface-visibility:hidden;">

                        {{-- MAGNETIC STRIP --}}
                        <div class="position-absolute top-0 start-0 w-100 bg-black"
                            style="height:14%;margin-top:12%;">
                        </div>

                        <div class="position-relative my-auto">

                            <div class="bg-black bg-opacity-50 border border-success rounded p-3 mb-3">

                                <small class="text-success fw-bold">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    ALAMAT RUMAH
                                </small>

                                <p class="text-white mb-0 mt-2">
                                    {{ $guru->alamat ?: 'Alamat belum tersedia' }}
                                </p>

                            </div>

                            <div class="text-white-50 small">

                                <strong class="text-success">
                                    Ketentuan Penggunaan:
                                </strong>

                                <ul class="mt-2 ps-3 mb-0">
                                    <li>Kartu ini merupakan identitas resmi tenaga pendidik SIAFI.</li>
                                    <li>Wajib dibawa atau diakses selama kegiatan belajar mengajar.</li>
                                    <li>Hanya dapat digunakan oleh pemilik sah kartu ini.</li>
                                </ul>

                            </div>

                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top border-success pt-2">

                            <small class="text-white-50">
                                Sistem Informasi Akademik & Presensi
                            </small>

                            <span class="text-success fw-bold small">
                                <i class="fas fa-shield-alt me-1"></i>
                                VERIFIED
                            </span>

                        </div>

                    </div>

                </div>
            </div>

            <div class="text-center mt-3">
                <span class="badge text-bg-info">
                    <i class="fas fa-hand-pointer me-1"></i>
                    Klik kartu untuk membalik
                </span>
            </div>

        </div>
    </div>
    @endif

    {{-- FORM PROFILE --}}
    <div class="row">

        {{-- INFORMASI PROFIL --}}
        <div class="col-lg-6 col-12 mb-4">

            <div class="card card-dark card-outline shadow-sm h-100">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-user-edit text-info me-2"></i>
                        Data Akun & Personal
                    </h3>
                </div>

                <div class="card-body">

                    <div class="alert alert-info">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle me-2 mt-1"></i>
                            <div>
                                <strong>Informasi Profil</strong>
                                <p class="small mb-0">
                                    Perbarui informasi profil utama dan alamat email akun Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    @include('profile.partials.update-profile-information-form')

                </div>

            </div>

        </div>

        {{-- PASSWORD --}}
        <div class="col-lg-6 col-12 mb-4">

            <div class="card card-dark card-outline shadow-sm h-100">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-lock text-warning me-2"></i>
                        Keamanan Sandi
                    </h3>
                </div>

                <div class="card-body">

                    <div class="alert alert-warning">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-shield-alt me-2 mt-1"></i>
                            <div>
                                <strong>Keamanan Akun</strong>
                                <p class="small mb-0">
                                    Gunakan kata sandi yang kuat untuk melindungi akun Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    @include('profile.partials.update-password-form')

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

{{-- JAVASCRIPT --}}
@push('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const flipCard = document.getElementById('id-card-flip');
    const btnDownload = document.getElementById('btn-download-card');

    // FLIP CARD
    if (flipCard) {
        flipCard.addEventListener('click', function () {
            flipCard.classList.toggle('is-flipped');

            flipCard.style.transform =
                flipCard.classList.contains('is-flipped')
                    ? 'rotateY(180deg)'
                    : 'rotateY(0deg)';
        });
    }

    // DOWNLOAD ID CARD
    if (btnDownload && flipCard) {

        btnDownload.addEventListener('click', async function (e) {

            e.stopPropagation();

            if (typeof html2canvas === 'undefined') {
                alert('Library html2canvas belum berhasil dimuat.');
                return;
            }

            const originalText = btnDownload.innerHTML;

            btnDownload.disabled = true;
            btnDownload.innerHTML =
                '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';

            try {

                const frontCard = document.getElementById('id-card-front');

                const canvas = await html2canvas(frontCard, {
                    scale: 3,
                    useCORS: true,
                    allowTaint: false,
                    backgroundColor: null,
                    logging: false
                });

                const downloadLink = document.createElement('a');

                downloadLink.href = canvas.toDataURL('image/png');

                downloadLink.download =
                    'ID_Card_{{ $guru ? Str::slug($guru->nama) : "Guru" }}.png';

                document.body.appendChild(downloadLink);
                downloadLink.click();
                downloadLink.remove();

            } catch (error) {

                console.error('Gagal mengunduh ID Card:', error);
                alert('Gagal memproses gambar ID Card.');

            } finally {

                btnDownload.disabled = false;
                btnDownload.innerHTML = originalText;

            }

        });

    }

});
</script>
@endpush
