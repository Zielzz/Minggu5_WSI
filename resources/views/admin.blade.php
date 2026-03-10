<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kazu Unity</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('Spike-Bootstrap-1.0.0/src/assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('Spike-Bootstrap-1.0.0/src/assets/css/styles.min.css') }}" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
        <div class="d-none d-xl-flex align-items-center gap-3">
          <a href="#" class="btn btn-outline-primary d-flex align-items-center gap-1 border-0 text-white px-6">
            <i class="ti ti-lifebuoy fs-5"></i> Ramzy
          </a>
        </div>
      </div>
    </div>

    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.html" class="text-nowrap logo-img">
            <img src="../assets/images/logos/logo.svg" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="./" aria-expanded="false">
                <iconify-icon icon="solar:atom-line-duotone"></iconify-icon>
                <span class="hide-menu">Landing Page</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="./admin" aria-expanded="false">
                <iconify-icon icon="solar:home-2-line-duotone"></iconify-icon>
                <span class="hide-menu">Admin Dashboard</span>
              </a>
            </li>

            {{-- ===== TAMBAHAN MENU CRUD ===== --}}
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Master Data</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ route('biodata.index') }}" aria-expanded="false">
                <iconify-icon icon="solar:user-id-line-duotone"></iconify-icon>
                <span class="hide-menu">Biodata</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link primary-hover-bg" href="{{ route('prestasi.index') }}" aria-expanded="false">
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
            {{-- ===== AKHIR MENU CRUD ===== --}}

          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
    </aside>
    <!--  Sidebar End -->

    <!--  Main wrapper -->
    <div class="body-wrapper">
      <div class="body-wrapper-inner">
        <div class="container-fluid">
          <!--  Header Start -->
          <header class="app-header">
            <nav class="navbar navbar-expand-lg navbar-light">
              <ul class="navbar-nav">
                <li class="nav-item d-block d-xl-none">
                  <a class="nav-link sidebartoggler " id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                  </a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link " href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <iconify-icon icon="solar:bell-linear" class="fs-6"></iconify-icon>
                    <div class="notification bg-primary rounded-circle"></div>
                  </a>
                  <div class="dropdown-menu dropdown-menu-animate-up" aria-labelledby="drop1">
                    <div class="message-body">
                      <a href="javascript:void(0)" class="dropdown-item">Item 1</a>
                      <a href="javascript:void(0)" class="dropdown-item">Item 2</a>
                    </div>
                  </div>
                </li>
              </ul>
              <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                  <a href="https://www.wrappixel.com/templates/spike-bootstrap-admin-dashboard/?ref=376" target="_blank"
                    class="btn btn-primary">Check Pro Template</a>
                  <li class="nav-item dropdown">
                    <a class="nav-link " href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                      aria-expanded="false">
                      <img src="../assets/images/profile/user1.jpg" alt="" width="35" height="35"
                        class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                      <div class="message-body">
                        <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                          <i class="ti ti-user fs-6"></i>
                          <p class="mb-0 fs-3">My Profile</p>
                        </a>
                        <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                          <i class="ti ti-mail fs-6"></i>
                          <p class="mb-0 fs-3">My Account</p>
                        </a>
                        <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                          <i class="ti ti-list-check fs-6"></i>
                          <p class="mb-0 fs-3">My Task</p>
                        </a>
                        <a href="./authentication-login.html"
                          class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </nav>
          </header>
          <!--  Header End -->

          <!--  Row 1 - Dashboard Cards -->
          <div class="row">
            <div class="col-lg-8 d-flex align-items-strech">
              <div class="card w-100">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <h5 class="card-title fw-semibold">Profit & Expenses</h5>
                  </div>
                  <div id="profit"></div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="row">
                <div class="col-lg-12 col-sm-6">
                  <div class="card overflow-hidden">
                    <div class="card-body p-4">
                      <h5 class="card-title mb-10 fw-semibold">Traffic Distribution</h5>
                      <div class="row align-items-center">
                        <div class="col-7">
                          <h4 class="fw-semibold mb-3">$36,358</h4>
                          <div class="d-flex align-items-center mb-2">
                            <span class="me-1 rounded-circle bg-light-success round-20 d-flex align-items-center justify-content-center">
                              <i class="ti ti-arrow-up-left text-success"></i>
                            </span>
                            <p class="text-dark me-1 fs-3 mb-0">+9%</p>
                            <p class="fs-3 mb-0">last year</p>
                          </div>
                        </div>
                        <div class="col-5">
                          <div class="d-flex justify-content-center">
                            <div id="grade"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12 col-sm-6">
                  <div class="card">
                    <div class="card-body">
                      <div class="row align-items-start">
                        <div class="col-8">
                          <h5 class="card-title mb-10 fw-semibold">Product Sales</h5>
                          <h4 class="fw-semibold mb-3">$6,820</h4>
                        </div>
                        <div class="col-4">
                          <div class="d-flex justify-content-end">
                            <div class="text-white bg-danger rounded-circle p-6 d-flex align-items-center justify-content-center">
                              <i class="ti ti-currency-dollar fs-6"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div id="earning"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- END Row 1 -->

        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/app.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/libs/simplebar/dist/simplebar.js') }}"></script>
  <script src="{{ asset('Spike-Bootstrap-1.0.0/src/assets/js/dashboard.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>