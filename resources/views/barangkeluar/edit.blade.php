<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Edit Barang Keluar</title>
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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Edit Barang Keluar</h4>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Form Edit Barang Keluar</h5>
                                        <small class="text-muted float-end">Pastikan data perubahan sudah benar</small>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('barangkeluar.update', $barangkeluar->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label class="form-label" for="id_barang">Pilih Barang</label>
                                                <select class="form-select @error('id_barang') is-invalid @enderror" id="id_barang" name="id_barang" required>
                                                    <option value="" disabled>-- Pilih Barang --</option>
                                                    @foreach($barang as $data)
                                                        <option value="{{ $data->id }}" {{ (old('id_barang', $barangkeluar->id_barang) == $data->id) ? 'selected' : '' }}>
                                                            {{ $data->nama_barang }} (Stok Saat Ini: {{ $data->stok }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('id_barang')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="merk">Merek</label>
                                                <input type="text" class="form-control @error('merk') is-invalid @enderror" id="merk" name="merk" placeholder="Merek barang" value="{{ old('merk', $barangkeluar->merk) }}" required />
                                                @error('merk')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="row">
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="jumlah">Jumlah Keluar</label>
                                                    <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" placeholder="jumlah keluar" value="{{ old('jumlah', $barangkeluar->jumlah) }}" required />
                                                    @error('jumlah')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="tanggal_keluar_barang">Tanggal Keluar</label>
                                                    <input type="date" class="form-control @error('tanggal_keluar_barang') is-invalid @enderror" id="tanggal_keluar_barang" name="tanggal_keluar_barang" value="{{ old('tanggal_keluar_barang', $barangkeluar->tanggal_keluar_barang) }}" required />
                                                    @error('tanggal_keluar_barang')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="keterangan">Keterangan (Opsional)</label>
                                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="keterangan">{{ old('keterangan', $barangkeluar->keterangan) }}</textarea>
                                            </div>

                                            <div class="mt-4">
                                                <button type="submit" class="btn btn-primary me-2">Perbarui Data</button>
                                                <a href="{{ route('barangkeluar.index') }}" class="btn btn-outline-secondary">Batal</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>