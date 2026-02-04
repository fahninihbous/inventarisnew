<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Tambah Data Peminjaman | Sneat Dashboard</title>

    <meta name="description" content="" />

    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <link rel="stylesheet" href="{{asset('assets/vendor/css/core.css')}}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{asset('assets/vendor/css/theme-default.css')}}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{asset('assets/css/demo.css')}}" />

    <link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />

    <script src="{{asset('assets/vendor/js/helpers.js')}}"></script>
    <script src="{{asset('assets/js/config.js')}}"></script>
  </head>

  <body>
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        @include('layouts.components.sidebar')
        <div class="layout-page">
          @include('layouts.components.navbar')
          <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Tambah Peminjaman</h4>
              <div class="row">
                <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Form Tambah Data Peminjaman</h5>
                      <small class="text-muted float-end">Pastikan stok barang mencukupi</small>
                    </div>
                    <div class="card-body">
                      <form action="{{ route('peminjaman.store') }}" method="post">
                        @csrf   
                        
                        <div class="mb-3">
                          <label class="form-label" for="nama_peminjaman">Nama Peminjam</label>
                          <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-user"></i></span>
                            <input
                              name="nama_peminjaman"
                              id="nama_peminjaman"
                              type="text"
                              class="form-control"
                              placeholder="Masukkan Nama Peminjam"
                              required
                            />
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label" for="id_barang">Pilih Barang</label>
                          <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-package"></i></span>
                            <select class="form-select" name="id_barang" id="id_barang" required>
                                <option value="" selected disabled>Pilih barang yang tersedia...</option>
                                @foreach ($barang as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label" for="jumlah_barang_dipinjam">Jumlah Barang Dipinjam</label>
                          <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-hash"></i></span>
                            <input
                              name="jumlah_barang_dipinjam"
                              id="jumlah_barang_dipinjam"
                              type="number"
                              class="form-control"
                              placeholder="Masukkan Jumlah"
                              min="1"
                              required
                            />
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label" for="tanggal_peminjaman">Tanggal Peminjaman</label>
                          <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-calendar"></i></span>
                            <input
                              name="tanggal_peminjaman"
                              id="tanggal_peminjaman"
                              type="date"
                              class="form-control"
                              value="{{ date('Y-m-d') }}"
                              required
                            />
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label" for="keterangan">Keterangan</label>
                          <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-comment-detail"></i></span>
                            <textarea
                              name="keterangan"
                              id="keterangan"
                              class="form-control"
                              placeholder="Keterangan tambahan (opsional)"
                              rows="2"
                            ></textarea>
                          </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Data</button>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @include('layouts.components.footer')
            <div class="content-backdrop fade"></div>
          </div>
          </div>
        </div>

      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>