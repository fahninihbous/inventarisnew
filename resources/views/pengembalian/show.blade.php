<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Detail Pengembalian | Sneat Dashboard</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layouts.components.sidebar')
            <div class="layout-page">
                <div class="content-wrapper">
                    @include('layouts.components.navbar')
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Detail Pengembalian</h4>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Detail Data Pengembalian</h5>
                                        <small class="text-muted float-end">Status: Dikembalikan</small>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Pengembali</label>
                                            <input type="text" class="form-control" value="{{ $datapengembalian->nama_pengembalian }}" readonly />
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Barang Yang Dikembalikan</label>
                                            <input type="text" class="form-control" value="{{ $datapengembalian->barang->nama_barang }}" readonly />
                                        </div>

                                        <div class="row">
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Jumlah Kembali</label>
                                                <input type="text" class="form-control" value="{{ $datapengembalian->jumlah_barang_dikembalikan }} unit" readonly />
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Tanggal Kembali</label>
                                                <input type="text" class="form-control" value="{{ $datapengembalian->tanggal_pengembalian }}" readonly />
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Keterangan Kondisi</label>
                                            <textarea class="form-control" rows="3" readonly>{{ $datapengembalian->keterangan ?? '-' }}</textarea>
                                        </div>

                                        <div class="mt-4">
                                            <a href="{{ route('pengembalian.index') }}" class="btn btn-primary">Kembali ke Daftar</a>
                                            <a href="{{ route('pengembalian.edit', $datapengembalian->id) }}" class="btn btn-warning">Edit Data</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('layouts.components.footer')
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>