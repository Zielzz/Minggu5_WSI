{{-- Gunakan file ini untuk BOTH create dan edit --}}
{{-- create: resources/views/admin/prestasi/create.blade.php --}}
{{-- edit:   resources/views/admin/prestasi/edit.blade.php --}}
{{-- Keduanya IDENTIK, hanya beda action, method, dan value --}}

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ isset($prestasi) ? 'Edit' : 'Tambah' }} Prestasi - Admin</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('Spike-Bootstrap-1.0.0/src/assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('Spike-Bootstrap-1.0.0/src/assets/css/styles.min.css') }}" />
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
              <a class="sidebar-link primary-hover-bg" href="{{ route('biodata.index') }}">
                <iconify-icon icon="solar:user-id-line-duotone"></iconify-icon>
                <span class="hide-menu">Biodata</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg active" href="{{ route('prestasi.index') }}">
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

          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title fw-semibold mb-0">
                        {{ isset($prestasi) ? 'Edit Prestasi' : 'Tambah Prestasi Baru' }}
                        <span class="badge bg-light-primary text-primary ms-2 fs-2">Eloquent</span>
                    </h5>
                    <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">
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

                  <form action="{{ isset($prestasi) ? route('prestasi.update', $prestasi->id) : route('prestasi.store') }}"
                    method="POST">
                    @csrf
                    @if(isset($prestasi)) @method('PUT') @endif

                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pemilik (Biodata) <span class="text-danger">*</span></label>
                        <select name="biodata_id" class="form-select @error('biodata_id') is-invalid @enderror">
                          <option value="">-- Pilih Pemilik --</option>
                          @foreach($biodatas as $bio)
                            <option value="{{ $bio->id }}"
                              {{ old('biodata_id', isset($prestasi) ? $prestasi->biodata_id : request('biodata_id')) == $bio->id ? 'selected' : '' }}>
                              {{ $bio->nama }} ({{ $bio->pekerjaan }})
                            </option>
                          @endforeach
                        </select>
                        @error('biodata_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                        <input type="number" name="tahun"
                          value="{{ old('tahun', isset($prestasi) ? $prestasi->tahun : '') }}"
                          class="form-control @error('tahun') is-invalid @enderror"
                          min="1900" max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                        @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Judul Prestasi <span class="text-danger">*</span></label>
                        <input type="text" name="judul"
                          value="{{ old('judul', isset($prestasi) ? $prestasi->judul : '') }}"
                          class="form-control @error('judul') is-invalid @enderror"
                          placeholder="Contoh: Juara 1 Hackathon Nasional">
                        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Institusi / Penyelenggara <span class="text-danger">*</span></label>
                        <input type="text" name="institusi"
                          value="{{ old('institusi', isset($prestasi) ? $prestasi->institusi : '') }}"
                          class="form-control @error('institusi') is-invalid @enderror"
                          placeholder="Contoh: Kemendikbud, Google, dll">
                        @error('institusi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                          class="form-control @error('keterangan') is-invalid @enderror"
                          placeholder="Deskripsi singkat tentang prestasi ini...">{{ old('keterangan', isset($prestasi) ? $prestasi->keterangan : '') }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                      </div>

                      <div class="col-12">
                        <button type="button" class="btn btn-primary me-2" onclick="confirmSimpan()">
                            <i class="ti ti-device-floppy me-1"></i>
                            {{ isset($prestasi) ? 'Update' : 'Simpan' }}
                        </button>
                        <a href="{{ route('prestasi.index') }}" class="btn btn-light">Batal</a>
                      </div>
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

  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/app.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/simplebar/dist/simplebar.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

  <script>
    document.querySelector('form').addEventListener('submit', function (e) {
        let valid = true;
        let messages = [];

        const biodata_id = document.querySelector('select[name="biodata_id"]').value;
        const judul = document.querySelector('input[name="judul"]').value.trim();
        const institusi = document.querySelector('input[name="institusi"]').value.trim();
        const tahun = document.querySelector('input[name="tahun"]').value.trim();
        const tahunInt = parseInt(tahun);
        const tahunSekarang = new Date().getFullYear();

        if (biodata_id === '') {
            valid = false;
            messages.push('Pemilik wajib dipilih.');
        }
        if (judul === '') {
            valid = false;
            messages.push('Judul prestasi wajib diisi.');
        }
        if (institusi === '') {
            valid = false;
            messages.push('Institusi wajib diisi.');
        }
        if (tahun === '') {
            valid = false;
            messages.push('Tahun wajib diisi.');
        } else if (isNaN(tahunInt) || tahunInt < 1900 || tahunInt > tahunSekarang) {
            valid = false;
            messages.push(`Tahun harus antara 1900 sampai ${tahunSekarang}.`);
        }

        if (!valid) {
            e.preventDefault();

            const oldAlert = document.getElementById('js-alert');
            if (oldAlert) oldAlert.remove();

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

            document.querySelector('form').before(alert);
            alert.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>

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