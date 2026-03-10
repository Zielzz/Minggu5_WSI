<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Biodata - Admin</title>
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
              <span class="hide-menu">Master Data</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg active" href="{{ route('biodata.index') }}">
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
                <a class="sidebar-link primary-hover-bg" href="{{ route('prestasi.query.index') }}">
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

          {{-- Form Edit Biodata --}}
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title fw-semibold mb-0">
                        Edit Biodata: {{ $biodata->nama }}
                        <span class="badge bg-light-primary text-primary ms-2 fs-2">Eloquent</span>
                    </h5>
                    <a href="{{ route('biodata.index') }}" class="btn btn-secondary">
                      <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                  </div>

                  @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      <strong><i class="ti ti-alert-circle me-1"></i> Terdapat kesalahan pada form:</strong>
                      <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                  @endif

                  <form action="{{ route('biodata.update', $biodata->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $biodata->nama) }}"
                          class="form-control @error('nama') is-invalid @enderror">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $biodata->email) }}"
                          class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $biodata->telepon) }}"
                          class="form-control @error('telepon') is-invalid @enderror">
                        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $biodata->pekerjaan) }}"
                          class="form-control @error('pekerjaan') is-invalid @enderror">
                        @error('pekerjaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Perusahaan / Instansi</label>
                        <input type="text" name="perusahaan" value="{{ old('perusahaan', $biodata->perusahaan) }}"
                          class="form-control @error('perusahaan') is-invalid @enderror">
                        @error('perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Bio</label>
                        <textarea name="deskripsi" rows="4"
                          class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $biodata->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-12">
                        <button type="button" class="btn btn-primary me-2" onclick="confirmSimpan()">
                            <i class="ti ti-device-floppy me-1"></i> Update
                        </button>
                        <a href="{{ route('biodata.index') }}" class="btn btn-light">Batal</a>
                      </div>
                    </div>
                  </form>

                </div>
              </div>
            </div>
          </div>

          {{-- Tabel Prestasi Milik Biodata Ini --}}
          <div class="row mt-2">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title fw-semibold mb-0">
                      <i class="ti ti-medal me-1 text-warning"></i>
                      Daftar Prestasi {{ $biodata->nama }}
                    </h5>
                    <a href="{{ route('prestasi.create') }}?biodata_id={{ $biodata->id }}" class="btn btn-success btn-sm">
                      <i class="ti ti-plus me-1"></i> Tambah Prestasi
                    </a>
                  </div>

                  @if(session('success_prestasi'))
                    <div class="alert alert-success alert-dismissible fade show">
                      {{ session('success_prestasi') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                  @endif

                  <div class="table-responsive">
                    <table id="prestasiTable" class="table table-bordered align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>#</th>
                          <th>Judul Prestasi</th>
                          <th>Institusi</th>
                          <th>Tahun</th>
                          <th>Keterangan</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($biodata->prestasis as $i => $p)
                          <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><span class="fw-semibold">{{ $p->judul }}</span></td>
                            <td>{{ $p->institusi }}</td>
                            <td><span class="badge bg-light-info text-info rounded-pill px-3">{{ $p->tahun }}</span></td>
                            <td>{{ $p->keterangan ?? '-' }}</td>
                            <td>
                              <a href="{{ route('prestasi.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                              </a>
                              <button type="button" class="btn btn-danger btn-sm"
                                  data-id="{{ $p->id }}"
                                  data-judul="{{ $p->judul }}"
                                  onclick="confirmDeletePrestasi(this.dataset.id, this.dataset.judul)">
                              <form id="delete-prestasi-{{ $p->id }}"
                                action="{{ route('prestasi.destroy', $p->id) }}"
                                method="POST" class="d-none">
                                @csrf @method('DELETE')
                              </form>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                              <i class="ti ti-mood-empty fs-6 me-2"></i>Belum ada prestasi.
                            </td>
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
    </div>
  </div>

  {{-- Modal Hapus Prestasi --}}
  <div class="modal fade" id="deletePrestasiModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-danger"><i class="ti ti-alert-triangle me-2"></i>Konfirmasi Hapus Prestasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Hapus prestasi: <strong id="deletePrestasiJudul"></strong>?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" id="confirmDeletePrestasiBtn">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal Konfirmasi Simpan --}}
<div class="modal fade" id="simpanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary">
                    <i class="ti ti-device-floppy me-2"></i>Konfirmasi Simpan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menyimpan data ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmSimpanBtn">
                    <i class="ti ti-device-floppy me-1"></i> Ya, Simpan
                </button>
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
      $('#prestasiTable').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' } });
    });
    let targetPrestasiId = null;
    function confirmDeletePrestasi(id, judul) {
      targetPrestasiId = id;
      document.getElementById('deletePrestasiJudul').innerText = judul;
      new bootstrap.Modal(document.getElementById('deletePrestasiModal')).show();
    }
    document.getElementById('confirmDeletePrestasiBtn').addEventListener('click', function () {
      if (targetPrestasiId) document.getElementById('delete-prestasi-' + targetPrestasiId).submit();
    });
  </script>

  <script>
    document.querySelector('form').addEventListener('submit', function (e) {
        let valid = true;
        let messages = [];

        const nama = document.querySelector('input[name="nama"]').value.trim();
        const email = document.querySelector('input[name="email"]').value.trim();
        const pekerjaan = document.querySelector('input[name="pekerjaan"]').value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (nama === '') {
            valid = false;
            messages.push('Nama wajib diisi.');
        }
        if (email === '') {
            valid = false;
            messages.push('Email wajib diisi.');
        } else if (!emailRegex.test(email)) {
            valid = false;
            messages.push('Format email tidak valid.');
        }
        if (pekerjaan === '') {
            valid = false;
            messages.push('Pekerjaan wajib diisi.');
        }

        if (!valid) {
            e.preventDefault();

            // Hapus alert lama kalau ada
            const oldAlert = document.getElementById('js-alert');
            if (oldAlert) oldAlert.remove();

            // Buat alert baru
            const alert = document.createElement('div');
            alert.id = 'js-alert';
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = `
                <strong><i class="ti ti-alert-circle me-1"></i> Terdapat kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    ${messages.map(m => `<li>${m}</li>`).join('')}
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            // Tampilkan di atas form
            document.querySelector('form').before(alert);

            // Scroll ke atas
            alert.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>

<script>
    function confirmSimpan() {
        new bootstrap.Modal(document.getElementById('simpanModal')).show();
    }

    document.getElementById('confirmSimpanBtn').addEventListener('click', function () {
        document.querySelector('form').submit();
    });
</script>
</body>
</html>