<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Prestasi (Query Builder) - Admin</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('Spike-Bootstrap-1.0.0/src/assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('Spike-Bootstrap-1.0.0/src/assets/css/styles.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
        <div class="d-none d-xl-flex align-items-center gap-3">
          <a href="#" class="btn btn-outline-primary d-flex align-items-center gap-1 border-0 text-white px-6">
            <i class="ti ti-lifebuoy fs-5"></i> Ramzy
          </a>
        </div>
      </div>
    </div>

    <aside class="left-sidebar">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="{{ url('/admin') }}" class="text-nowrap logo-img">
            <img src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/images/logos/logo.svg') }}" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ url('/') }}">
                <iconify-icon icon="solar:atom-line-duotone"></iconify-icon>
                <span class="hide-menu">Landing Page</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ url('/admin') }}">
                <iconify-icon icon="solar:home-2-line-duotone"></iconify-icon>
                <span class="hide-menu">Admin Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Eloquent</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ route('biodata.index') }}">
                <iconify-icon icon="solar:user-id-line-duotone"></iconify-icon>
                <span class="hide-menu">Biodata</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ route('prestasi.index') }}">
                <iconify-icon icon="solar:medal-ribbons-star-line-duotone"></iconify-icon>
                <span class="hide-menu">Prestasi</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Query Builder</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ route('biodata.query.index') }}">
                <iconify-icon icon="solar:user-id-bold-duotone"></iconify-icon>
                <span class="hide-menu">Biodata (Query)</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg {{ request()->is('admin/prestasi-query*') ? 'active' : '' }}" href="{{ route('prestasi.query.index') }}">
                <iconify-icon icon="solar:medal-star-bold-duotone"></iconify-icon>
                <span class="hide-menu">Prestasi (Query)</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <div class="body-wrapper">
      <div class="body-wrapper-inner">
        <div class="container-fluid">

          <header class="app-header">
            <nav class="navbar navbar-expand-lg navbar-light">
              <ul class="navbar-nav">
                <li class="nav-item d-block d-xl-none">
                  <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                  </a>
                </li>
              </ul>
            </nav>
          </header>

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title fw-semibold mb-0">
                      Data Prestasi
                      <span class="badge bg-light-warning text-warning ms-2 fs-2">Query Builder</span>
                    </h5>
                    <a href="{{ route('prestasi.query.create') }}" class="btn btn-primary">
                      <i class="ti ti-plus me-1"></i> Tambah Prestasi
                    </a>
                  </div>

                  @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <i class="ti ti-circle-check me-2"></i> {{ session('success') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                  @endif

                  <form action="{{ route('prestasi.filter') }}" method="GET" class="row g-2 mb-4">
                    <div class="col-md-4">
                        <select name="tahun" class="form-select">
                            <option value="">-- Semua Tahun --</option>
                            @foreach($tahunList ?? [] as $item)
                                <option value="{{ $item->tahun }}"
                                    {{ isset($tahun) && $tahun == $item->tahun ? 'selected' : '' }}>
                                    {{ $item->tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-filter me-1"></i> Filter
                        </button>
                    </div>
                    @if(isset($tahun) && $tahun)
                        <div class="col-md-2">
                            <a href="{{ route('prestasi.index') }}" class="btn btn-secondary w-100">
                                <i class="ti ti-x me-1"></i> Reset
                            </a>
                        </div>
                    @endif
                </form>

                  <div class="table-responsive">
                    <table id="prestasiTable" class="table table-bordered align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>#</th>
                          <th>Pemilik</th>
                          <th>Judul Prestasi</th>
                          <th>Institusi</th>
                          <th>Tahun</th>
                          <th>Keterangan</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($prestasis as $i => $p)
                          <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                              <div class="fw-semibold">{{ $p->nama_pemilik }}</div>
                              <small class="text-muted">{{ $p->pekerjaan_pemilik }}</small>
                            </td>
                            <td>{{ $p->judul }}</td>
                            <td>{{ $p->institusi }}</td>
                            <td><span class="badge bg-light-info text-info rounded-pill px-3">{{ $p->tahun }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit($p->keterangan, 50) ?? '-' }}</td>
                            <td>
                              <a href="{{ route('prestasi.query.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                              </a>
                              <button type="button" class="btn btn-danger btn-sm"
                                data-id="{{ $p->id }}"
                                data-judul="{{ $p->judul }}"
                                onclick="confirmDelete(this.dataset.id, this.dataset.judul)">
                                <i class="ti ti-trash"></i> Hapus
                              </button>
                              <form id="delete-form-{{ $p->id }}"
                                action="{{ route('prestasi.query.destroy', $p->id) }}"
                                method="POST" class="d-none">
                                @csrf @method('DELETE')
                              </form>
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- Modal Konfirmasi Hapus --}}
  <div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-danger"><i class="ti ti-alert-triangle me-2"></i>Konfirmasi Hapus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Hapus prestasi: <strong id="deleteJudul"></strong>?</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/app.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/simplebar/dist/simplebar.js') }}"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#prestasiTable').DataTable({
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
        columnDefs: [{ orderable: false, targets: [6] }]
      });
    });
    let targetId = null;
    function confirmDelete(id, judul) {
      targetId = id;
      document.getElementById('deleteJudul').innerText = judul;
      new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
    document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
      if (targetId) document.getElementById('delete-form-' + targetId).submit();
    });
  </script>
</body>
</html>