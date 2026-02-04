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

    <title>Data Peminjaman - Sneat Dashboard</title>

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
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sneat /</span> Data Peminjaman</h4>
              
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <h5 class="mb-0">Daftar Peminjaman</h5>
                  <a class="btn btn-primary" href="{{ route('peminjaman.create') }}">
                    <i class="bx bx-plus me-1"></i> Tambah Data
                  </a>
                </div>

                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th style="width: 5%">No</th>
                        <th>Nama Peminjam</th>
                        <th>Jumlah Meminjam</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Nama Barang</th>
                        <th>Keterangan</th>
                        <th class="text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @php $no = 1; @endphp
                      @foreach ($datapeminjaman as $data)
                        <tr>
                          <td><strong>{{ $no++ }}</strong></td>
                          <td>{{ $data->nama_peminjaman }}</td>
                          <td><span class="badge bg-label-info">{{ $data->jumlah_barang_dipinjam }}</span></td>
                          <td>{{ \Carbon\Carbon::parse($data->tanggal_peminjaman)->format('d-m-Y') }}</td>
                          <td>{{ $data->barang->nama_barang ?? 'Barang Dihapus' }}</td>
                          <td>{{ $data->keterangan ?? '-' }}</td>
                          
                          <td>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                              <a href="{{ route('peminjaman.show', $data->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                <i class="bx bx-show me-1"></i> Detail
                              </a>

                              <a href="{{ route('peminjaman.edit', $data->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                              </a>

                              <form action="{{ route('peminjaman.destroy', $data->id) }}" method="post" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                                  onclick="return confirm('Data ini akan dihapus permanen dan stok akan dikembalikan. Apakah Anda yakin?')">
                                  <i class="bx bx-trash me-1"></i> Hapus
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                      @endforeach
                      @if($datapeminjaman->isEmpty())
                      <tr>
                        <td colspan="7" class="text-center">Data masih kosong.</td>
                      </tr>
                      @endif
                    </tbody>
                  </table>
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

    <div class="buy-now">
      <a
        href="https://themeselection.com/products/sneat-bootstrap-html-admin-template/"
        target="_blank"
        class="btn btn-danger btn-buy-now"
        >Upgrade to Pro</a
      >
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>v