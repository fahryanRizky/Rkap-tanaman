<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
    <!--plugins-->
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="assets/css/dark-theme.css" />
    <link rel="stylesheet" href="assets/css/semi-dark.css" />
    <link rel="stylesheet" href="assets/css/header-colors.css" />
    <!--sweet alert-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Rocker - Bootstrap 5 Admin Dashboard Template</title>
    <style>
        :root {
            --ptpn-orange: #f57c00;
            --ptpn-orange-light: #ffb74d;
            --ptpn-orange-dark: #e65100;
            --ptpn-green: #2e7d32;
            --ptpn-green-light: #4caf50;
            --ptpn-green-dark: #1b5e20;
            --light-gray: #f5f5f5;
            --white: #ffffff;
            --off-white: #fafafa;
            --dark-gray: #333333;
        }

        /* Hide sidebar by default */
        .sidebar-wrapper {
            position: fixed;
            left: -250px;
            top: 0;
            height: 100%;
            width: 250px;
            z-index: 1000;
            transition: left 0.3s ease;
            background-color: #FAF9F6;
        }

        /* When sidebar is active */
        .sidebar-wrapper.active {
            left: 0;
        }

        /* Adjust main content area */
        .page-wrapper {
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }

        /* When sidebar is active, push content */
        .page-wrapper.active {
            margin-left: 250px;
        }

        /* Adjust topbar */
        .topbar {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 999;
            transition: left 0.3s ease;
            background-color: #556B2F;
        }

        /* When sidebar is active, adjust topbar */
        .topbar.active {
            left: 250px;
        }

        /* Ensure welcome text is always visible */
        .user-info {
            display: flex !important;
            flex-direction: column;
            align-items: flex-end;
        }

        #android-welcome {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* For mobile devices */
        @media (max-width: 991px) {
            .page-wrapper.active {
                margin-left: 0;
                position: relative;
            }
            .topbar.active {
                left: 0;
            }
            /* Add overlay when sidebar is active on mobile */
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.4);
                z-index: 999;
            }
            .overlay.active {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .user-info p {
                font-size: 0.9rem;
                text-align: right;
            }
            /* Ensure welcome text is visible on small screens */
            .user-box {
                display: flex !important;
                align-items: center !important;
            }
            .user-info {
                display: flex !important;
                min-width: 120px !important;
            }
        }

        /* Menu styling fixes */
        .metismenu {
            padding: 0;
            list-style: none;
        }

        /* Add proper spacing between parent menu and submenu */
        .metismenu > li {
            margin-bottom: 5px;
        }

        /* Ensure parent menu items are visually distinct */
        .metismenu .has-arrow {
            position: relative;
            border-radius: 5px;
        }

        /* Important: This ensures submenu is visually separate */
        .metismenu ul {
            list-style: none;
            padding: 0;
            margin: 0;
            background-color: transparent;
            padding-left: 44px; /* Align with parent icon */
            margin-top: 5px;
            border-left: 1px solid rgba(0, 0, 0, 0.1);
        }

        /* Style submenu items differently */
        .metismenu ul a {
            padding: 6px 15px;
            font-size: 14px;
            border-radius: 5px;
        }

        /* Fix for arrow indicator */
        .metismenu .has-arrow::after {
            position: absolute;
            content: '';
            width: 0.5em;
            height: 0.5em;
            border-width: 0 2px 2px 0;
            border-style: solid;
            border-color: #adb5bd;
            right: 15px;
            transform: rotate(45deg) translate(0, -50%);
            transform-origin: top;
            top: 50%;
            transition: all .3s ease-out;
        }

        .metismenu .mm-active > .has-arrow::after,
        .metismenu .has-arrow[aria-expanded="true"]::after {
            transform: rotate(-135deg) translate(0, -50%);
        }

        /* Additional fixes for menu styling */
        .metismenu a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
        }

        .metismenu .parent-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: rgba(0, 0, 0, 0.05);
            margin-right: 10px;
        }

        .metismenu .menu-title {
            flex: 1;
        }

        /* Fix for page content */
        .page-content {
            padding-top: 60px; /* Adjust based on your topbar height */
        }
    </style>
</head>
<body>
    <!-- Overlay for mobile -->
    <div class="overlay" id="sidebar-overlay"></div>

    <!-- Page wrapper -->
    <div class="page-wrapper" id="page-wrapper">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center" style="">
            <nav class="navbar navbar-expand w-100">
                <div class="mobile-toggle-menu" id="toggle-sidebar">
                    <i class='bx bx-menu text-white fs-3'></i>
                </div>
                <div class="user-box dropdown ms-auto">
                    <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-info pe-2 text-end">
                            <p class="user-name mb-0 text-light" id="android-welcome">{{ $ucapan }}</p>
                            <p class="designattion mb-0 text-light">{{ $unit }}</p>
                        </div>
                        <img src="{{ asset('storage/foto/profile.png') }}" class="user-img rounded-circle" alt="user avatar" width="40" height="40">
                    </a>
                </div>
            </nav>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar-wrapper" id="sidebar-wrapper" style="max-height: 100vh; overflow: hidden;">
            <div class="sidebar-header d-flex align-items-center p-3 border-bottom">
                <img src="{{ asset('storage/foto/ptpnLogo.jpg') }}" alt="Logo PTPN" style="border-radius: 50%;" class="logo-icon me-2">
                <h4 class="logo-text mb-0">RKAP TANAMAN</h4>
                <div class="close-sidebar ms-auto d-lg-none">
                    <i class="bx bx-x"></i>
                </div>
            </div>
            <ul class="metismenu" id="menu">
                <li>
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bxs-dashboard"></i></div>
                        <div class="menu-title">Dashboard</div>
                    </a>
                    <ul>
                        <li><a href="index.html"><i class="bx bx-file"></i>Default</a></li>
                        <li><a href="index2.html"><i class="bx bx-file-blank"></i>Alternate</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bx-edit"></i></div>
                        <div class="menu-title">Form</div>
                    </a>
                    <ul>
                        <li><a href="kertas"><i class="bx bx-note"></i>Transaksi Kertas Kerja</a></li>
                        <li><a href="#"><i class="bx bx-calendar"></i>Calendar</a></li>
                    </ul>
                </li>
                <a href="settingan">
                    <div class="parent-icon"><i class="bx bx-cog"></i></div>
                    <div class="menu-title">Setting</div>
                </a>
                <a href="#" id="logoutButton">
                    <div class="parent-icon"><i class="bx bx-log-out"></i></div>
                    <div class="menu-title">Logout</div>
                </a>
                <li>
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class="bx bxs-dashboard"></i></div>
                        <div class="menu-title">Tampil Data</div>
                    </a>
                    <ul>
                        <li><a href="transaksi"><i class="bx bx-receipt"></i> Data Transaksi</a></li>
                        <li><a href="transaksikertaskerja"><i class="bx bx-file-blank"></i> Transaksi Kertas Kerja</a></li>
                        <li><a href="kebun"><i class="bx bx-leaf"></i> Data Kebun</a></li>
                        <li><a href="uraian"><i class="bx bx-list-ul"></i> Data Uraian</a></li>
                        <li><a href="Suburaian"><i class="bx bx-list-check"></i> Data Sub Uraian</a></li>
                        <li><a href="periode"><i class="bx bx-calendar"></i> Data Periode</a></li>
                        <li><a href="satuan"><i class="bx bx-ruler"></i> Data Satuan</a></li>
                    </ul>
                </li>
            </ul>
        </aside>

        <!-- Main content -->
        <div class="page-content">
            @yield('content')
        </div>
    </div>

    @include('navside.footer')

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <!--app JS-->
    <script src="assets/js/app.js"></script>
    <script>
        $(document).ready(function () {
            // Tampilkan "Selamat datang" di semua tampilan
            $('#android-welcome').show();

            // Pastikan teks selamat datang selalu terlihat
            function ensureWelcomeVisible() {
                $('#android-welcome').css({
                    'display': 'block',
                    'visibility': 'visible',
                    'opacity': '1'
                });
            }

            // Panggil fungsi saat halaman dimuat
            ensureWelcomeVisible();

            // Panggil fungsi lagi setelah beberapa detik untuk mengatasi masalah timing
            setTimeout(ensureWelcomeVisible, 500);
            setTimeout(ensureWelcomeVisible, 1000);

            // Initialize MetisMenu
            $("#menu").metisMenu();

            // Initialize perfect scrollbar for sidebar
            var ps = null;
            if ($(".sidebar-wrapper").length) {
                ps = new PerfectScrollbar('.sidebar-wrapper');
            }

            // Toggle sidebar function
            function toggleSidebar() {
                $("#sidebar-wrapper").toggleClass("active");
                $("#page-wrapper").toggleClass("active");
                $(".topbar").toggleClass("active");
                $("#sidebar-overlay").toggleClass("active");

                // Update perfect scrollbar when sidebar is toggled
                if (ps) {
                    setTimeout(function () {
                        ps.update();
                    }, 300);
                }
            }

            // Toggle sidebar when menu icon is clicked
            $("#toggle-sidebar").on("click", function (e) {
                e.preventDefault();
                toggleSidebar();
            });

            // Close sidebar when clicking on overlay (mobile)
            $("#sidebar-overlay").on("click", function () {
                toggleSidebar();
            });

            // Close sidebar when X is clicked (mobile)
            $(".close-sidebar").on("click", function () {
                toggleSidebar();
            });

            // Make parent-icon clickable to show sidebar if hidden
            $(".parent-icon").on("click", function (e) {
                // If sidebar is not active, activate it
                if (!$("#sidebar-wrapper").hasClass("active")) {
                    toggleSidebar();
                }
            });

            // Handle window resize
            $(window).resize(function () {
                if ($(window).width() > 991) {
                    $("#sidebar-overlay").removeClass("active");
                }
                // Update perfect scrollbar on resize
                if (ps) {
                    ps.update();
                }
                
                // Pastikan teks selamat datang tetap terlihat saat resize
                ensureWelcomeVisible();
            });
        });
       
        // Modern Logout Button Handler
document.getElementById('logoutButton').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Animasi hover pada tombol saat diklik
    this.classList.add('pulse-effect');
    
    // Konfigurasi SweetAlert2 dengan desain modern
    Swal.fire({
        title: '<span class="logout-title">Keluar dari Aplikasi?</span>',
        html: '<p class="logout-message">Sesi Anda akan berakhir dan Anda perlu login kembali untuk mengakses aplikasi.</p>',
        icon: 'question',
        iconColor: '#3a7bd5',
        background: 'rgba(255, 255, 255, 0.95)',
        backdrop: `rgba(38, 38, 38, 0.4)`,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        },
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Keluar',
        cancelButtonText: '<i class="fas fa-times"></i> Batal',
        confirmButtonColor: '#FF5252',
        cancelButtonColor: '#4F5B66',
        customClass: {
            confirmButton: 'btn-logout-confirm',
            cancelButton: 'btn-logout-cancel',
            title: 'modern-swal-title',
            popup: 'modern-swal-popup'
        },
        buttonsStyling: true,
        reverseButtons: true,
        padding: '1.5em',
        width: 'auto',
        heightAuto: false,
        focusConfirm: false
    }).then((result) => {
        // Hapus efek animasi dari tombol
        this.classList.remove('pulse-effect');
        
        if (result.isConfirmed) {
            // Tampilkan loading state
            Swal.fire({
                title: 'Logging out...',
                html: 'Anda akan dialihkan dalam beberapa saat',
                timer: 1500,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                },
                willClose: () => {
                    // Redirect ke halaman logout
                    window.location.href = "/logout";
                }
            });
        }
    });
});

// Tambahkan CSS untuk animasi dan styling
const logoutStyle = document.createElement('style');
logoutStyle.textContent = `
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .pulse-effect {
        animation: pulse 0.5s ease-in-out;
    }
    
    .modern-swal-popup {
        border-radius: 15px !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }
    
    .modern-swal-title {
        font-weight: 600 !important;
        letter-spacing: 0.5px !important;
    }
    
    .logout-title {
        font-size: 1.5rem;
        color: #333;
    }
    
    .logout-message {
        color: #666;
        font-size: 1rem;
        margin-top: 0.5rem;
    }
    
    .btn-logout-confirm, .btn-logout-cancel {
        border-radius: 50px !important;
        padding: 12px 24px !important;
        font-weight: 500 !important;
        letter-spacing: 0.5px !important;
        transition: all 0.3s ease !important;
    }
    
    .btn-logout-confirm:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 5px 15px rgba(255, 82, 82, 0.4) !important;
    }
    
    .btn-logout-cancel:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 5px 15px rgba(79, 91, 102, 0.4) !important;
    }
`;
document.head.appendChild(logoutStyle);
    </script>
</body>
</html>