<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Edit Pengembalian | Sneat Dashboard</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layouts.components.sidebar')
            <div class="layout-page">
                @include('layouts.components.navbar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Edit Pengembalian</h4>
                        <div class="row">
                            <div class="col-xl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Form Edit Data Pengembalian</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('pengembalian.update', $datapengembalian->id) }}" method="post">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Nama Pengembali</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text"><i class="bx bx-user-check"></i></span>
                                                    <input name="nama_pengembalian" type="text" class="form-control" value="{{ old('nama_pengembalian', $datapengembalian->nama_pengembalian) }}" required />
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Pilih Barang</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text"><i class="bx bx-package"></i></span>
                                                    <select class="form-select" name="id_barang" required>
                                                        @foreach ($barang as $item)
                                                            <option value="{{ $item->id }}" {{ $item->id == $datapengembalian->id_barang ? 'selected' : '' }}>
                                                                {{ $item->nama_barang }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Barang Kembali</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text"><i class="bx bx-redo"></i></span>
                                                    <input name="jumlah_barang_dikembalikan" type="number" class="form-control" value="{{ old('jumlah_barang_kembali', $datapengembalian->jumlah_barang_dikembalikan) }}" required />
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Pengembalian</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text"><i class="bx bx-calendar-check"></i></span>
                                                    <input name="tanggal_pengembalian" type="date" class="form-control" value="{{ old('tanggal_pengembalian', $datapengembalian->tanggal_pengembalian) }}" required />
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Keterangan Kondisi</label>
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text"><i class="bx bx-info-circle"></i></span>
                                                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $datapengembalian->keterangan) }}</textarea>
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <button type="submit" class="btn btn-success me-2">Update Data</button>
                                                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary">Batal</a>
                                            </div>
                                        </form>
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