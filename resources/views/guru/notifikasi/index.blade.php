
@extends('layouts.guru')

@section('title', 'Notifikasi Saya')
@section('page_title', 'Notifikasi')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="row mb-3 mt-3">
        <div class="col-12">
            <div class="card card-outline card-success shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">

                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <span class="bg-success text-white rounded p-3 d-inline-block">
                                        <i class="fas fa-bell fa-lg"></i>
                                    </span>
                                </div>

                                <div>
                                    <h5 class="font-weight-bold mb-1">
                                        Pusat Notifikasi
                                    </h5>
                                    <p class="text-muted mb-0">
                                        Pantau status persetujuan izin dan berkas absensi Anda.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mt-3 mt-md-0 text-md-right">
                            <form action="{{ route('guru.notifikasi.readAll') }}"
                                  method="POST">
                                @csrf

                                <button type="submit"
                                        class="btn btn-success btn-sm btn-block btn-md-inline-block">
                                    <i class="fas fa-envelope-open mr-1"></i>
                                    Tandai Semua Dibaca
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- STATISTIK NOTIFIKASI --}}
    <div class="row">

        <div class="col-lg-4 col-md-6 col-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $notifikasis->total() }}</h3>
                    <p>Total Notifikasi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="small-box-footer">
                    <i class="fas fa-inbox mr-1"></i> Seluruh riwayat
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>
                        {{ $notifikasis->getCollection()->whereNull('read_at')->count() }}
                    </h3>
                    <p>Belum Dibaca (Halaman Ini)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="small-box-footer">
                    <i class="fas fa-circle mr-1"></i> Notifikasi baru
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>
                        {{ $notifikasis->getCollection()->whereNotNull('read_at')->count() }}
                    </h3>
                    <p>Sudah Dibaca (Halaman Ini)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <div class="small-box-footer">
                    <i class="fas fa-check-double mr-1"></i> Sudah diperiksa
                </div>
            </div>
        </div>

    </div>


    {{-- DAFTAR NOTIFIKASI --}}
    <div class="card card-outline card-primary shadow-sm">

        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-inbox mr-2 text-primary"></i>
                Riwayat Notifikasi
            </h3>

            <div class="card-tools">
                <span class="badge badge-primary">
                    {{ $notifikasis->total() }} Notifikasi
                </span>
            </div>
        </div>


        <div class="card-body p-0">

            @forelse($notifikasis as $notif)

                @php
                    $isUnread = is_null($notif->read_at);
                    $isApproved = $notif->status_persetujuan === 'disetujui';

                    $colorClass = $isApproved ? 'success' : 'danger';
                    $iconClass = $isApproved ? 'fa-check-circle' : 'fa-times-circle';

                    $title = $isApproved
                        ? 'Pengajuan Disetujui'
                        : 'Pengajuan Ditolak';
                @endphp

                <div class="p-3 border-bottom {{ $isUnread ? 'bg-light' : 'bg-white' }}">

                    <div class="row align-items-start">

                        {{-- ICON STATUS --}}
                        <div class="col-auto pr-0">
                            <span class="d-inline-flex align-items-center justify-content-center bg-{{ $colorClass }} text-white rounded-circle"
                                  style="width: 42px; height: 42px;">
                                <i class="fas {{ $iconClass }}"></i>
                            </span>
                        </div>

                        {{-- KONTEN --}}
                        <div class="col">

                            <div class="d-flex flex-wrap align-items-center mb-1">

                                <h6 class="font-weight-bold mb-1 mr-2">
                                    {{ $title }}
                                </h6>

                                @if($isUnread)
                                    <span class="badge badge-success mb-1">
                                        <i class="fas fa-circle mr-1"></i>
                                        Baru
                                    </span>
                                @else
                                    <span class="badge badge-light border text-secondary mb-1">
                                        <i class="fas fa-check-double mr-1"></i>
                                        Dibaca
                                    </span>
                                @endif

                            </div>

                            <p class="text-muted mb-2">
                                {{ $notif->pesan }}
                            </p>

                            <small class="text-muted">
                                <i class="far fa-clock mr-1"></i>

                                {{ $notif->created_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                            </small>

                        </div>

                        {{-- INDIKATOR --}}
                        <div class="col-auto text-right">
                            @if($isUnread)
                                <span class="text-success"
                                      title="Belum dibaca">
                                    <i class="fas fa-circle"></i>
                                </span>
                            @else
                                <span class="text-muted"
                                      title="Sudah dibaca">
                                    <i class="fas fa-check-double"></i>
                                </span>
                            @endif
                        </div>

                    </div>

                </div>

            @empty

                {{-- EMPTY STATE --}}
                <div class="text-center p-5">

                    <div class="mb-3">
                        <i class="far fa-bell-slash fa-4x text-muted"></i>
                    </div>

                    <h5 class="font-weight-bold text-secondary">
                        Belum Ada Notifikasi
                    </h5>

                    <p class="text-muted mb-0">
                        Belum ada riwayat notifikasi yang masuk.
                        Informasi terbaru akan muncul di halaman ini.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- FOOTER / PAGINATION --}}
        @if($notifikasis->hasPages())

            <div class="card-footer bg-white">

                <div class="row align-items-center">

                    <div class="col-md-6">
                        <small class="text-muted">
                            Menampilkan
                            <strong>{{ $notifikasis->firstItem() ?? 0 }}</strong>
                            -
                            <strong>{{ $notifikasis->lastItem() ?? 0 }}</strong>
                            dari
                            <strong>{{ $notifikasis->total() }}</strong>
                            notifikasi
                        </small>
                    </div>

                    <div class="col-md-6 mt-3 mt-md-0">
                        <div class="float-md-right">
                            {{ $notifikasis->links() }}
                        </div>
                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection
