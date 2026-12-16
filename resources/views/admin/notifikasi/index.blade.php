
@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="card card-dark card-outline mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <h4 class="mb-1">
                        <i class="fas fa-bell me-2"></i>
                        Notifikasi Pengajuan Izin
                    </h4>

                    <p class="text-secondary mb-0">
                        Lihat semua pengajuan izin guru dan kelola status notifikasi yang sudah dibaca.
                    </p>
                </div>

                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">

                    <div class="text-nowrap">
                        <span class="text-secondary">Belum dibaca:</span>
                        <span class="badge text-bg-primary fs-6">
                            {{ $unread_count }}
                        </span>
                    </div>

                    @if($unread_count > 0)
                        <form action="{{ route('admin.notifikasi.baca-semua') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check-double me-1"></i>
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>


    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- STATISTIK NOTIFIKASI --}}
    <div class="row">

        <div class="col-md-6 mb-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-primary">
                    <i class="fas fa-bell"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Belum Dibaca</span>
                    <span class="info-box-number">{{ $unread_count }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-success">
                    <i class="fas fa-check-double"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Notifikasi</span>
                    <span class="info-box-number">{{ $notifikasi->total() }}</span>
                </div>
            </div>
        </div>

    </div>


    {{-- MAIN NOTIFICATION CARD --}}
    <div class="card card-dark card-outline">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-inbox me-2"></i>
                Daftar Notifikasi
            </h3>

            <div class="card-tools">
                <span class="badge text-bg-secondary">
                    {{ $notifikasi->total() }} Notifikasi
                </span>
            </div>
        </div>


        <div class="card-body p-0">

            @forelse($notifikasi as $item)

                <div class="p-3 p-md-4 border-bottom">

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">

                        {{-- NOTIFICATION INFORMATION --}}
                        <div class="flex-grow-1">

                            {{-- DATE AND STATUS --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">

                                <span class="text-secondary small">
                                    <i class="far fa-clock me-1"></i>
                                    {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                                </span>

                                @if($item->read_at)
                                    <span class="badge text-bg-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Sudah Dibaca
                                    </span>
                                @else
                                    <span class="badge text-bg-primary">
                                        <i class="fas fa-envelope me-1"></i>
                                        Belum Dibaca
                                    </span>
                                @endif

                            </div>


                            {{-- MESSAGE --}}
                            <h6 class="mb-2">
                                <i class="fas fa-bell me-1 text-primary"></i>
                                {{ $item->pesan }}
                            </h6>


                            {{-- ATTENDANCE DETAILS --}}
                            @if($item->absensi)

                                <div class="card card-secondary card-outline mb-0 mt-3">

                                    <div class="card-body py-3">

                                        <div class="row">

                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <span class="text-secondary small d-block">
                                                    <i class="fas fa-user-tie me-1"></i>
                                                    Nama Guru
                                                </span>

                                                <strong>
                                                    {{ $item->absensi->guru?->nama ?? 'N/A' }}
                                                </strong>
                                            </div>


                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <span class="text-secondary small d-block">
                                                    <i class="fas fa-calendar-alt me-1"></i>
                                                    Tanggal Absensi
                                                </span>

                                                <strong>
                                                    {{ $item->absensi->tanggal->translatedFormat('d M Y') }}
                                                </strong>
                                            </div>


                                            <div class="col-md-4">
                                                <span class="text-secondary small d-block">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Status Absensi
                                                </span>

                                                <strong class="text-capitalize">
                                                    {{ str_replace('_', ' ', $item->absensi->status) }}
                                                </strong>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                            @endif

                        </div>


                        {{-- ACTION BUTTON --}}
                        @if(!$item->read_at)

                            <div class="flex-shrink-0">

                                <form action="{{ route('admin.notifikasi.baca', $item) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success btn-sm text-nowrap">
                                        <i class="fas fa-check me-1"></i>
                                        Tandai Dibaca
                                    </button>

                                </form>

                            </div>

                        @else

                            <div class="flex-shrink-0">
                                <span class="badge text-bg-success p-2">
                                    <i class="fas fa-check-double me-1"></i>
                                    Selesai
                                </span>
                            </div>

                        @endif

                    </div>

                </div>

            @empty

                {{-- EMPTY STATE --}}
                <div class="text-center p-5">

                    <div class="mb-3">
                        <i class="fas fa-bell-slash fa-3x text-secondary"></i>
                    </div>

                    <h5>Belum Ada Notifikasi</h5>

                    <p class="text-secondary mb-0">
                        Belum ada notifikasi pengajuan izin guru yang tersedia saat ini.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if($notifikasi->hasPages())

            <div class="card-footer clearfix">

                <div class="float-start text-secondary small mt-2">
                    Menampilkan {{ $notifikasi->firstItem() ?? 0 }}
                    sampai {{ $notifikasi->lastItem() ?? 0 }}
                    dari {{ $notifikasi->total() }} notifikasi
                </div>

                <div class="float-end">
                    {{ $notifikasi->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

@endsection
