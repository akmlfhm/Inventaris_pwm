<!DOCTYPE html>
<html lang="en">
	@props(['page_heading' => ''])


<head>
	<meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Inventaris - Dashboard</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <link href="{{asset('enno/assets/img/logo-muhammadiyah.png')}}" rel="icon">

	<!-- General CSS Files -->
	<link rel="stylesheet" href="{{ url('assets/bootstrap/css/bootstrap.min.css') }}" />
	<link rel="stylesheet" href="{{ url('assets/fontawesome/css/all.css') }}" />

	<!-- CSS Libraries -->
	<link rel="stylesheet" href="https://cdn.datatables.net/2.0.6/css/dataTables.bootstrap4.css" />

	<!-- Template CSS -->
	<link rel="stylesheet" href="{{ url('assets/css/style.css') }}" />
	<link rel="stylesheet" href="{{ url('assets/css/components.css') }}" />

	<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/css/tom-select.min.css" rel="stylesheet" />
	<link rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/css/tom-select.bootstrap4.min.css" />


 <style>
    /* ====== Background Utama ====== */
    body {
        background: linear-gradient(135deg, #007B46, #005C34);
        background-attachment: fixed;
        color: #000000ff;
    }

    /* ====== Sidebar ====== */
    .main-sidebar {
        background: linear-gradient(180deg, #007744);
        box-shadow: 2px 0 15px rgba(0,0,0,0.3);
    }

    .sidebar-brand a {
        color: #000000ff !important;
        font-weight: bold;
    }

    .sidebar-menu li a {
        color: #000000ff !important;
        transition: all 0.3s ease;
    }

    .sidebar-menu li a:hover {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        color: #000000ff !important;
    }

    /* ====== Navbar ====== */
    .navbar-bg {
        background: linear-gradient(90deg, #007B46, #005C34) !important;
    }

    /* ====== Card Supaya Kontras ====== */
    .card {
        background: rgba(255, 255, 255, 0.92) !important;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    /* ====== Judul Section ====== */
    .section-header h1 {
        font-weight: 800;
        background: linear-gradient(90deg, #000000ff, #000000ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

/* Warna teks sidebar jadi hitam */
.main-sidebar,
.sidebar-menu li a,
.sidebar-menu li a i,
.sidebar-brand a {
    color: #ffffffff !important;
}

/* Warna teks saat hover tetap kontras */
.sidebar-menu li a:hover {
    color: #000000ff !important; /* teks gelap */
    background: rgba(0, 0, 0, 0.05);
}

/* Perbaikan untuk menu aktif */
.sidebar-menu li.active > a,
.sidebar-menu li a.active {
    background: rgba(255, 255, 255, 0.92) !important;
    color: #000000ff !important; /* Teks gelap */
    font-weight: 600;
    border-radius: 6px;
    box-shadow: inset 4px 0 0 #000000ff; /* Indikator kiri gelap */
}

/* Tambahkan aturan ini untuk ikon */
.sidebar-menu li.active > a .fas,
.sidebar-menu li a.active .fas {
    color: #000000ff !important; /* Warna ikon jadi gelap */
}


</style>

</head>

</head>

<body>
	
	<div id="app">
		<div class="main-wrapper">
			<div class="navbar-bg"></div>
			<nav class="navbar navbar-expand-lg main-navbar">
				<form class="form-inline mr-auto">
					<ul class="navbar-nav mr-3">
						<li>
							<a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a>
						</li>
					</ul>
				</form>
				<ul class="navbar-nav navbar-right">
					<li class="dropdown">
						<a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
							<img alt="image" src="../assets/img/avatar/avatar-1.png" class="rounded-circle mr-1" />
							<div class="d-sm-none d-lg-inline-block">Halo, {{ auth()->user()->name }}</div>
						</a>
						<div class="dropdown-menu dropdown-menu-right">
							<div class="dropdown-title">Akun sejak: {{ auth()->user()->diffForHumanDate(auth()->user()->created_at) }}
							</div>
							@can('mengatur profile')
							<a href="{{ route('profile.index') }}" class="dropdown-item has-icon"> <i class="fas fa-cog"></i>
								Pengaturan Profil </a>
							@endcan
							<div class="dropdown-divider"></div>
							{{--
							<a class="dropdown-item has-icon text-danger" href="{{ route('logout') }}">
								<i class="fas fa-sign-out-alt"></i>
								{{ __('Logout') }}
							</a>
							--}}
							<form id="logout-form" action="{{ route('logout') }}" method="POST">
								@csrf

								<button type="submit" class="dropdown-item has-icon btn-link text-danger logout">
									Logout
								</button>
							</form>
						</div>
					</li>
				</ul>
			</nav>

			<div class="main-sidebar">
				<aside id="sidebar-wrapper">
					<div class="sidebar-brand" style="text-align: center; padding: 0px;">
   						 <img src="{{ asset('enno/assets/img/Logo Resmi PWM PUTIH.png') }}" alt="Logo" style="height: 100px; display: block; margin: 0 auto;">
   						 <a href="{{ route('home') }}" style="color: white; text-decoration: none; margin-top: -25px; display: block;">Data Inventaris</a>
					</div>
					<div class="sidebar-brand sidebar-brand-sm">
						<a href="{{ route('home') }}">INV</a>
					</div>
					<ul class="sidebar-menu">
						<li class="menu-header">Dashboard</li>
						<li class="nav-item dropdown{{ request()->routeIs('home') ? ' active' : '' }}">
							<a href="{{ route('home') }}" class="nav-link"><i class="fas fa-dashboard"></i><span>Dashboard</span></a>
						</li>
						<li class="menu-header">Manajemen</li>
						@can('lihat barang')
						<li class="nav-item dropdown{{ request()->routeIs('barang.index') ? ' active' : '' }}">
							<a href="{{ route('barang.index') }}" class="nav-link"><i class="fas fa-boxes-stacked"></i> <span>Data
									Barang</span></a>
						</li>
						@endcan @can('lihat gedung')
						<li class="nav-item dropdown{{ request()->routeIs('gedung.index') ? ' active' : '' }}">
    						<a href="{{ route('gedung.index') }}" class="nav-link">
        						<i class="fas fa-building"></i> 
        						<span>Data Gedung</span>
    						</a>
						</li>
						@endcan @can('lihat kendaraan')
						<li class="nav-item dropdown{{ request()->routeIs('kendaraan.index') ? ' active' : '' }}">
    						<a href="{{ route('kendaraan.index') }}" class="nav-link">
        						<i class="fas fa-car"></i> 
        						<span>Data Kendaraan</span>
    						</a>
						</li>												
						@endcan @can('lihat tanah')
						<li class="nav-item dropdown{{ request()->routeIs('tanah.index') ? ' active' : '' }}">
    						<a href="{{ route('tanah.index') }}" class="nav-link">
        						<i class="fas fa-map"></i> 
        						<span>Data Tanah</span>
    						</a>
						</li>												
						@endcan 
						@can('lihat perolehan')
						<li class="nav-item dropdown{{ request()->routeIs('perolehan.index') ? ' active' : '' }}">
							<a class="nav-link" href="{{ route('perolehan.index') }}"><i class="fas fa-face-laugh"></i>
								<span>Data Perolehan</span></a>
						</li>
						@endcan @can('lihat ruangan')
						<li class="nav-item dropdown{{ request()->routeIs('ruangan.index') ? ' active' : '' }}">
							<a class="nav-link" href="{{ route('ruangan.index') }}"><i class="fas fa-map-location-dot"></i> <span>Data
									Ruangan</span></a>
						</li>
						@endcan @can('lihat pengguna')
						<li class="nav-item dropdown{{ request()->routeIs('pengguna.index') ? ' active' : '' }}">
							<a href="{{ route('pengguna.index') }}" class="nav-link"><i class="fas fa-users"></i> <span>Data
									Pengguna</span></a>
						</li>
						@endcan
						<li class="menu-header">Pengaturan</li>
						@can('mengatur profile')
						<li class="nav-item dropdown{{ request()->routeIs('profile.index') ? ' active' : '' }}">
							<a href="{{ route('profile.index') }}" class="nav-link"><i class="fas fa-cog"></i> <span>Pengaturan
									Profil</span></a>
						</li>
						@endcan @can('lihat peran dan hak akses')
						<li class="nav-item dropdown{{ request()->routeIs('peran-dan-hak-akses.index') ? ' active' : '' }}">
							<a href="{{ route('peran-dan-hak-akses.index') }}" class="nav-link"><i class="fas fa-user-shield"></i>
								<span>Peran & Hak Akses</span></a>
						</li>
						@endcan 

					</ul>

					<div class="mt-4 mb-4 p-3 hide-sidebar-mini">
						<form id="logout-form" action="{{ route('logout') }}" method="POST">
							<button type="submit" class="btn btn-danger btn-lg btn-block btn-icon-split logout">
								<i class="fas fa-fw fa-sign-out-alt"></i>
								Logout
							</button>
							@csrf
						</form>
					</div>
				</aside>
			</div>

			<!-- Main Content -->
			<div class="main-content">
				<section class="section">
					<div class="section-header">
						<h1>{{ $page_heading }}</h1>
					</div>

					{{ $slot }}
				</section>
			</div>
		</div>
	</div>

	<!-- General JS Scripts -->
	<script src="{{ url('assets/js/jquery-3.5.1.min.js') }}"></script>
	<script src="{{ url('assets/js/popper.min.js') }}"></script>
	<script src="{{ url('assets/bootstrap/js/bootstrap.min.js') }}"></script>
	<script src="{{ url('assets/js/jquery.nicescroll.min.js') }}"></script>
	<script src="{{ url('assets/js/moment.min.js') }}"></script>
	<script src="{{ url('assets/js/stisla.js') }}"></script>

	<!-- JS Libraies -->
	<script src="https://cdn.datatables.net/2.0.6/js/dataTables.js"></script>
	<script src="https://cdn.datatables.net/2.0.6/js/dataTables.bootstrap4.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

	<!-- Template JS File -->
	<script src="{{ url('assets/js/scripts.js') }}"></script>
	<script src="{{ url('assets/js/custom.js') }}"></script>

	<!-- Page Specific JS File -->
	<script src="{{ url('assets/js/page/index-0.js') }}"></script>

	<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/js/tom-select.complete.min.js"></script>

	<script src="{{ asset('js/scripts.js') }}"></script>

	<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

	<script>
		$(document).ready(function () {
        $(".delete-button").click(function (e) {
          e.preventDefault();
          Swal.fire({
            title: "Hapus?",
            text: "Data tidak akan bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya",
            cancelButtonText: "Batal",
            reverseButtons: true,
          }).then((result) => {
            if (result.value) {
              $(this).parent().submit();
            }
          });
        });

        $(".logout").click(function (e) {
          e.preventDefault();
          Swal.fire({
            title: "Keluar?",
            text: "Anda akan keluar dari aplikasi!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya",
            cancelButtonText: "Batal",
            reverseButtons: true,
          }).then((result) => {
            if (result.value) {
              $(this).parent().submit();
            }
          });
        });
      });
	</script>
	@stack('modal')
	@stack('js')
</body>

</html>
