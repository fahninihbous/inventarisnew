<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Barang Keluar - Sneat Dashboard</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />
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
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Barang Keluar</h4>

              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Data Riwayat Barang Keluar</h5>
                  <a href="{{ route('barangkeluar.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Tambah Barang
                  </a>
                </div>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Merek</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal Keluar</th>
                        <th class="text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @php $no = 1; @endphp
                      @forelse($barangkeluar as $item)
                      <tr>
                        <td><strong>{{ $no++ }}</strong></td>
                        <td>{{ $item->barang->nama_barang ?? 'Barang Tidak Ditemukan' }}</td>
                        <td>{{ $item->merk }}</td>
                        <td><span class="badge bg-label-danger">-{{ $item->jumlah }}</span></td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td><strong>{{ \Carbon\Carbon::parse($item->tanggal_keluar_barang)->format('d-m-Y') }}</strong></td>
                        <td>
                          <div class="d-flex justify-content-center align-items-center gap-2">
                              <a href="{{ route('barangkeluar.show', $item->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                <i class="bx bx-show me-1"></i> Detail
                              </a>

                              <a href="{{ route('barangkeluar.edit', $item->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                              </a>

                              <form action="{{ route('barangkeluar.destroy', $item->id) }}" method="post" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                                  onclick="return confirm('Data ini akan dihapus permanen. Apakah Anda yakin?')">
                                  <i class="bx bx-trash me-1"></i> Hapus
                                </button>
                              </form>
                            </div>
                      </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="7" class="text-center">Data masih kosong.</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
  </body>
</html>