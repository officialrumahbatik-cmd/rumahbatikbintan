<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel — Rumah Batik Bintan</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 (Subtle Utility Icons Only) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #0f172a;
            --primary-dark: #090d16;
            --primary-light: #1e293b;
            --accent: #d97706;
            --accent-dark: #b45309;
            --accent-soft: rgba(217, 119, 6, 0.08);
            --bg-page: #f8fafc;
            --white: #ffffff;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-subtle: 0 1px 3px rgba(0, 0, 0, 0.04);
            --shadow-card: 0 2px 12px rgba(15, 23, 42, 0.03);
            --transition: all 0.15s ease-in-out;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* =========================================
           SIDEBAR NAVIGATION (Clean Enterprise Minimalist)
           ========================================= */
        .admin-sidebar {
            width: 260px;
            background: var(--primary-dark);
            color: rgba(255, 255, 255, 0.85);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            overflow: hidden;
        }

        .sidebar-brand {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(0, 0, 0, 0.2);
        }

        .sidebar-brand img {
            height: 34px;
            width: auto;
            border-radius: 4px;
            background: #ffffff;
            padding: 2px;
        }

        .sidebar-brand-text h6 {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: #ffffff;
            margin: 0;
            line-height: 1.2;
        }

        .sidebar-brand-text small {
            font-size: 10px;
            color: var(--gray-400);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            display: block;
            margin-top: 2px;
        }

        .sidebar-menu {
            padding: 12px 10px;
            display: flex;
            flex-direction: column;
            gap: 1px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 3px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 2px;
        }

        .sidebar-heading {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.35);
            padding: 14px 12px 4px;
        }

        .sidebar-menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            color: rgba(255, 255, 255, 0.65);
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
        }

        .sidebar-menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }

        .sidebar-menu-item.active {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font-weight: 600;
            border-left: 2.5px solid var(--accent);
        }

        .sidebar-menu-item i {
            font-size: 13px;
            width: 16px;
            text-align: center;
            opacity: 0.8;
            flex-shrink: 0;
        }

        .sidebar-menu-item.active i {
            opacity: 1;
            color: var(--accent);
        }

        /* =========================================
           MAIN CONTENT WRAPPER & HEADER
           ========================================= */
        .admin-main {
            margin-left: 260px;
            padding: 24px 30px 60px;
            min-height: 100vh;
        }

        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            background: #ffffff;
            padding: 14px 20px;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-subtle);
        }

        .admin-topbar-title h4 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: var(--primary);
        }

        .admin-topbar-title small {
            font-size: 11.5px;
            color: var(--text-secondary);
            font-weight: 400;
            display: block;
            margin-top: 1px;
        }

        /* Tab Content Transitions (Clean & Instant) */
        .dashboard-tab-content {
            display: none;
        }

        .dashboard-tab-content.active {
            display: block;
        }

        /* =========================================
           CARD SYSTEM
           ========================================= */
        .card-custom {
            background: #ffffff;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-subtle);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header-custom {
            padding: 16px 20px;
            background: #ffffff;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .card-header-custom h5 {
            font-size: 14.5px;
            font-weight: 700;
            margin: 0;
            color: var(--primary);
        }

        .card-header-custom p {
            font-size: 12px;
            color: var(--text-secondary);
            margin: 3px 0 0;
        }

        .card-body-custom {
            padding: 20px;
        }

        /* Buttons */
        .btn-accent {
            background: var(--primary);
            color: #ffffff;
            font-weight: 600;
            font-size: 12.5px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--primary);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            text-decoration: none;
            cursor: pointer;
        }

        .btn-accent:hover {
            background: var(--primary-light);
            color: #ffffff;
            border-color: var(--primary-light);
        }

        .btn-primary-action {
            background: var(--accent);
            color: #ffffff;
            font-weight: 600;
            font-size: 12.5px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary-action:hover {
            background: var(--accent-dark);
            color: #ffffff;
        }

        /* Form Controls */
        .form-label-custom {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 5px;
            display: block;
        }

        .form-label-custom span.req {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-hint {
            font-size: 11px;
            color: var(--text-secondary);
            margin-top: 4px;
            display: block;
            line-height: 1.35;
        }

        .form-control, .form-select {
            font-size: 13px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-300);
            padding: 8px 11px;
            background-color: #ffffff;
            color: var(--text-main);
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-soft);
            background-color: #ffffff;
        }

        /* Stat Card (Clean Analytic Box) */
        .stat-card {
            background: #ffffff;
            border-radius: var(--radius-md);
            padding: 16px 18px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-subtle);
            height: 100%;
            cursor: pointer;
            transition: var(--transition);
        }

        .stat-card:hover {
            border-color: var(--gray-400);
        }

        .stat-label {
            font-size: 11.5px;
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
            margin-top: 6px;
            line-height: 1;
        }

        /* Visual Upload Box */
        .visual-upload-box {
            background: #ffffff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 16px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .visual-preview-frame {
            width: 100%;
            height: 140px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            background: #0f172a;
            border: 1px solid var(--gray-200);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-preview-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Motif Card */
        .motif-edit-card {
            background: #ffffff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 16px;
            margin-bottom: 16px;
        }

        /* Tables */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: var(--gray-100);
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 11px 14px;
            border-bottom: 1px solid var(--gray-200);
            white-space: nowrap;
        }

        .table-custom tbody td {
            padding: 12px 14px;
            font-size: 13px;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-200);
        }

        .product-thumb {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid var(--gray-200);
        }

        .btn-action {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            border: 1px solid var(--gray-300);
            background: #ffffff;
            color: var(--text-secondary);
            transition: var(--transition);
            text-decoration: none;
            cursor: pointer;
        }

        .btn-action:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--gray-100);
        }

        /* Overview Section Navigation List */
        .section-nav-card {
            padding: 14px 16px;
            background: #ffffff;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-nav-card:hover {
            border-color: var(--accent);
            background: #fafafa;
        }

        .section-nav-card h6 {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        .section-nav-card small {
            font-size: 11.5px;
            color: var(--text-secondary);
            display: block;
            margin-top: 2px;
        }

        /* Mobile Sidebar */
        .admin-sidebar-toggle {
            display: none;
            background: transparent;
            border: none;
            font-size: 18px;
            color: var(--primary);
            cursor: pointer;
        }

        .admin-sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 99;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.2s ease-in-out;
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .admin-sidebar-overlay.active {
                display: block;
            }
            .admin-sidebar-toggle {
                display: block;
            }
            .admin-main {
                margin-left: 0;
                padding: 14px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/admin-batik-information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-language.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor-feedback.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-site-translations.css') }}">
    <script src="{{ asset('js/admin-site-translations.js') }}" defer></script>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan">
            <div class="sidebar-brand-text">
                <h6>RUMAH BATIK BINTAN</h6>
                <small>Pengelola Sanggar</small>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-heading">DASHBOARD</div>
            <a onclick="switchTab('overview')" id="menu-overview" class="sidebar-menu-item active">
                <i class="fas fa-chart-pie"></i>
                <span>Ringkasan Overview</span>
            </a>

            <div class="sidebar-heading">KONTEN SITUS</div>
            <a onclick="switchTab('sec-hero')" id="menu-sec-hero" class="sidebar-menu-item">
                <i class="fas fa-image"></i>
                <span>Hero & Banner Utama</span>
            </a>
            <a onclick="switchTab('sec-about')" id="menu-sec-about" class="sidebar-menu-item">
                <i class="fas fa-info-circle"></i>
                <span>Tentang Kami (Profil)</span>
            </a>
            <a onclick="switchTab('sec-batik-information')" id="menu-sec-batik-information" class="sidebar-menu-item">
                <i class="fas fa-book-open"></i>
                <span>Halaman Tentang Batik</span>
            </a>
            <a onclick="switchTab('sec-batik-manes')" id="menu-sec-batik-manes" class="sidebar-menu-item">
                <i class="fas fa-layer-group"></i>
                <span>Motif Batik Manes</span>
            </a>
            <a onclick="switchTab('sec-products')" id="menu-sec-products" class="sidebar-menu-item">
                <i class="fas fa-tshirt"></i>
                <span>Katalog Produk</span>
            </a>
            <a onclick="switchTab('sec-workshop')" id="menu-sec-workshop" class="sidebar-menu-item">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Workshop & Nilai</span>
            </a>
            <a onclick="switchTab('sec-events')" id="menu-sec-events" class="sidebar-menu-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Event & Kegiatan</span>
            </a>
            <a onclick="switchTab('sec-feedback')" id="menu-sec-feedback" class="sidebar-menu-item">
                <i class="fas fa-comment-dots"></i>
                <span>Ulasan Pengunjung</span>
            </a>
            <a onclick="switchTab('sec-gallery')" id="menu-sec-gallery" class="sidebar-menu-item">
                <i class="fas fa-images"></i>
                <span>Galeri Foto</span>
            </a>
            <a onclick="switchTab('sec-faqs')" id="menu-sec-faqs" class="sidebar-menu-item">
                <i class="fas fa-question-circle"></i>
                <span>Tanya Jawab (FAQ)</span>
            </a>
            <a onclick="switchTab('sec-contact')" id="menu-sec-contact" class="sidebar-menu-item">
                <i class="fas fa-address-book"></i>
                <span>Kontak & Lokasi</span>
            </a>

            <a onclick="switchTab('sec-translations')" id="menu-sec-translations" class="sidebar-menu-item"><i class="fas fa-language"></i><span>Bahasa Website</span></a>
            <div class="sidebar-heading">INTERAKSI</div>
            <a onclick="switchTab('reservations-table')" id="menu-reservations-table" class="sidebar-menu-item">
                <i class="fas fa-calendar-check"></i>
                <span>Reservasi Workshop</span>
            </a>
            <a onclick="switchTab('messages-table')" id="menu-messages-table" class="sidebar-menu-item">
                <i class="fas fa-envelope"></i>
                <span>Pesan Masuk</span>
            </a>

            <div class="sidebar-heading">AKUN</div>
            <a onclick="switchTab('security-settings')" id="menu-security-settings" class="sidebar-menu-item">
                <i class="fas fa-user-lock"></i>
                <span>Keamanan Akun</span>
            </a>
        </nav>
    </aside>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <!-- TOPBAR -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="admin-sidebar-toggle" id="adminSidebarToggle" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="admin-topbar-title">
                    <h4 id="page-title">Ringkasan Overview</h4>
                    <small id="page-subtitle">Panel kontrol dan pengelolaan konten Rumah Batik Bintan</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 me-1">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 12px; background: var(--primary);">
                        M
                    </div>
                    <div class="d-none d-sm-block">
                        <strong class="d-block text-dark" style="font-size: 12px; line-height: 1.2;">Pak Miko</strong>
                        <small class="text-muted d-block" style="font-size: 10px;">Administrator</small>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 px-3 fw-semibold" style="font-size: 12px;">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        @if($translationAlerts)
        <div class="alert alert-warning rounded-2 mb-4" role="status" data-translation-alert>
            <strong>Terjemahan perlu diperbarui</strong>
            <p class="small mb-2">Ada teks yang belum diterjemahkan atau perlu diperiksa setelah perubahan Bahasa Indonesia. Konten Indonesia tetap dapat disimpan seperti biasa.</p>
            <div class="d-flex flex-wrap gap-3">
                @foreach($translationAlerts as $locale => $translationAlert)
                <a class="alert-link small" href="{{ route('admin.dashboard', ['translations' => 1, 'translation_locale' => $locale, 'translation_group' => $translationAlert['group']]) }}">{{ $translationAlert['label'] }}: {{ $translationAlert['count'] }} teks — Periksa terjemahan</a>
                @endforeach
            </div>
        </div>
        @endif

        @include('admin.partials.site-translations-editor')
        @include('admin.partials.visitor-feedback-editor')

        <!-- FLASH NOTIFICATION -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-2 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <div class="me-2 fw-bold">Berhasil:</div>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-2 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <div class="me-2 fw-bold">Perhatian:</div>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-2 border-0 shadow-sm mb-4" role="alert">
            <div class="fw-bold mb-1">Terdapat kesalahan input:</div>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- ============================================ -->
        <!-- TAB 0: RINGKASAN OVERVIEW                    -->
        <!-- ============================================ -->
        <div id="tab-overview" class="dashboard-tab-content active">
            <div class="row g-3 mb-4">
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="stat-card" onclick="switchTab('sec-products')">
                        <div class="stat-label">Produk Batik</div>
                        <div class="stat-number">{{ $stats['total_products'] }}</div>
                    </div>
                </div>
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="stat-card" onclick="switchTab('sec-events')">
                        <div class="stat-label">Event & Kegiatan</div>
                        <div class="stat-number">{{ $stats['total_events'] }}</div>
                    </div>
                </div>
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="stat-card" onclick="switchTab('sec-gallery')">
                        <div class="stat-label">Foto Galeri</div>
                        <div class="stat-number">{{ $stats['total_galleries'] ?? count($galleries) }}</div>
                    </div>
                </div>
                <div class="col-lg col-md-6 col-sm-6">
                    <div class="stat-card" onclick="switchTab('reservations-table')">
                        <div class="stat-label">Pendaftar Workshop</div>
                        <div class="stat-number">{{ $stats['total_reservations'] }}</div>
                    </div>
                </div>
                <div class="col-lg col-md-6 col-sm-6">
                    <div class="stat-card" onclick="switchTab('messages-table')">
                        <div class="stat-label">Pesan Masuk</div>
                        <div class="stat-number">{{ $stats['total_messages'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Quick Navigation List -->
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <div>
                        <h5>Kelola Konten Halaman Utama</h5>
                        <p>Pilih bagian yang ingin diperbarui:</p>
                    </div>
                </div>
                <div class="card-body-custom">
                    <div class="row g-3">
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-hero')">
                                <div>
                                    <h6>Hero & Banner Utama</h6>
                                    <small>Headline, slogan & foto banner</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-about')">
                                <div>
                                    <h6>Tentang Kami (Profil)</h6>
                                    <small>Sejarah, pendiri & foto profil</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-batik-manes')">
                                <div>
                                    <h6>Motif Batik Manes</h6>
                                    <small>5 motif khas & narasi filosofi</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-products')">
                                <div>
                                    <h6>Katalog Produk</h6>
                                    <small>Koleksi pakaian & kain batik</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-workshop')">
                                <div>
                                    <h6>Workshop & Nilai</h6>
                                    <small>Kelas membatik, visi & misi</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-events')">
                                <div>
                                    <h6>Event & Kegiatan</h6>
                                    <small>Agenda pameran & workshop</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-gallery')">
                                <div>
                                    <h6>Galeri Foto</h6>
                                    <small>Dokumentasi karya & suasana</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-faqs')">
                                <div>
                                    <h6>Tanya Jawab (FAQ)</h6>
                                    <small>Daftar pertanyaan dan jawaban</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="section-nav-card" onclick="switchTab('sec-contact')">
                                <div>
                                    <h6>Kontak & Lokasi</h6>
                                    <small>WhatsApp, email, medsos & maps</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 1: HERO & BANNER UTAMA                   -->
        <!-- ============================================ -->
        <div id="tab-sec-hero" class="dashboard-tab-content">
            <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-custom mb-4">
                    <div class="card-header-custom">
                        <div>
                            <h5>Teks & Tombol Hero Utama</h5>
                            <p>Pengaturan judul headline, slogan, dan tombol navigasi.</p>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Perubahan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Tag Lokasi (Atas Judul)</label>
                                        <input type="text" name="hero_location_tag" class="form-control" value="{{ $content['hero_location_tag'] ?? 'DESA WISATA EKANG ANCULAI • KABUPATEN BINTAN' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Slogan Tagline Sanggar</label>
                                        <input type="text" name="hero_tagline" class="form-control" value="{{ $content['hero_tagline'] ?? 'Ingat ya, Batik itu dicanting bukan diprint!' }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-custom">Judul Utama Headline (H1)<span class="req">*</span></label>
                                    <input type="text" name="hero_title" class="form-control fw-bold" value="{{ $content['hero_title'] ?? '' }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-custom">Deskripsi Pengantar Hero</label>
                                    <textarea name="hero_lead_text" class="form-control" rows="2">{{ $content['hero_lead_text'] ?? '' }}</textarea>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label-custom">Teks Tombol Navigasi</label>
                                        <input type="text" name="nav_cta_btn" class="form-control" value="{{ $content['nav_cta_btn'] ?? 'Daftar Workshop' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-custom">Teks Tombol CTA Utama</label>
                                        <input type="text" name="hero_cta_primary" class="form-control" value="{{ $content['hero_cta_primary'] ?? 'Daftar Workshop' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-custom">Teks Tombol CTA Sekunder</label>
                                        <input type="text" name="hero_cta_secondary" class="form-control" value="{{ $content['hero_cta_secondary'] ?? 'Lihat Produk' }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="visual-upload-box">
                                    <label class="form-label-custom mb-2">Logo Resmi Sanggar</label>
                                    <div class="visual-preview-frame" style="height: 120px; background: #0f172a;">
                                        <img id="site_logo_preview" src="{{ $mediaAssets['site_logo'] }}" alt="Logo Sanggar" style="max-height: 70px; max-width: 80%; object-fit: contain;">
                                    </div>
                                    <label class="form-label-custom mt-auto">Ganti File Logo:</label>
                                    <input type="file" name="media_site_logo_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'site_logo_preview')">
                                    <input type="hidden" name="media_site_logo" value="{{ $mediaAssets['site_logo'] }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5 Hero Slideshow Photos Card -->
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>5 Foto Background Hero (Slideshow Beranda)</h5>
                            <p>Latar belakang hero berganti secara otomatis menggunakan 5 foto ini:</p>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Semua Slide
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            @for($i = 1; $i <= 5; $i++)
                            @php
                                $slideKey = 'hero_slide_' . $i;
                                $slideLabels = [
                                    1 => 'Slide 1 (Banner Utama)',
                                    2 => 'Slide 2 (Aktivitas 1)',
                                    3 => 'Slide 3 (Aktivitas 2)',
                                    4 => 'Slide 4 (Workshop)',
                                    5 => 'Slide 5 (Dokumentasi)'
                                ];
                            @endphp
                            <div class="col-lg-4 col-md-6">
                                <div class="visual-upload-box">
                                    <label class="form-label-custom mb-2">{{ $slideLabels[$i] }}</label>
                                    <div class="visual-preview-frame" style="height: 120px;">
                                        <img id="hero_slide_{{ $i }}_preview" src="{{ $mediaAssets[$slideKey] }}" alt="Slide {{ $i }}">
                                    </div>
                                    <label class="form-label-custom mt-auto">Unggah Foto Baru:</label>
                                    <input type="file" name="hero_slide_{{ $i }}_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'hero_slide_{{ $i }}_preview')">
                                    <input type="hidden" name="hero_slide_{{ $i }}" value="{{ $mediaAssets[$slideKey] }}">
                                    @if($i === 1)
                                    <input type="hidden" name="media_hero_bg" value="{{ $mediaAssets[$slideKey] }}">
                                    @endif
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- ============================================ -->
        <!-- TAB 2: TENTANG KAMI (PROFIL SANGGAR)         -->
        <!-- ============================================ -->
        <div id="tab-sec-about" class="dashboard-tab-content">
            <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Tentang Kami (Profil Sanggar)</h5>
                            <p>Pengaturan sejarah sanggar, pendiri, dan media gambar.</p>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Perubahan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <!-- Visual Images Side-by-Side -->
                        <div class="mb-4">
                            <label class="form-label-custom mb-3">PENGATURAN GAMBAR PROFIL</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="visual-upload-box">
                                        <label class="form-label-custom mb-2">Foto Utama Profil Sanggar</label>
                                        <div class="visual-preview-frame" style="height: 140px;">
                                            <img id="about_slide_1_preview" src="{{ $mediaAssets['about_slide_1'] ?? $mediaAssets['about_img'] }}" alt="Foto Profil">
                                        </div>
                                        <label class="form-label-custom mt-auto">Ganti Foto Utama:</label>
                                        <input type="file" name="about_slide_1_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'about_slide_1_preview')">
                                        <input type="hidden" name="about_slide_1" value="{{ $mediaAssets['about_slide_1'] ?? $mediaAssets['about_img'] }}">
                                        <input type="hidden" name="media_about_img" value="{{ $mediaAssets['about_slide_1'] ?? $mediaAssets['about_img'] }}">
                                        <span class="form-hint">Foto di samping teks narasi sejarah.</span>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="visual-upload-box">
                                        <label class="form-label-custom mb-2">Foto Latar Belakang Seksi</label>
                                        <div class="visual-preview-frame" style="height: 140px;">
                                            <img id="about_bg_preview" src="{{ asset($mediaAssets['about_bg'] ?? '/assets/activity_1.png') }}" alt="Background Profil">
                                        </div>
                                        <label class="form-label-custom mt-auto">Ganti Foto Latar:</label>
                                        <input type="file" name="media_about_bg_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'about_bg_preview')">
                                        <input type="hidden" name="media_about_bg" value="{{ $mediaAssets['about_bg'] ?? '/assets/activity_1.png' }}">
                                        <span class="form-hint">Foto latar belakang dengan filter transparan.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Text Inputs -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Judul Seksi Profil</label>
                                <input type="text" name="profile_title" class="form-control fw-bold" value="{{ $content['profile_title'] ?? 'mengapa kami?' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Nama Pendiri Sanggar</label>
                                <input type="text" name="profile_founder" class="form-control" value="{{ $content['profile_founder'] ?? 'Bapak Trimajniko (Miko)' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Paragraf 1: Sejarah & Perintisan</label>
                                <textarea name="profile_desc" class="form-control" rows="4">{{ $content['profile_desc'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Paragraf 2: Eduwisata & Batik Manes</label>
                                <textarea name="profile_desc_2" class="form-control" rows="4">{{ $content['profile_desc_2'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- ============================================ -->
        <!-- TAB 3: MOTIF BATIK MANES                     -->
        <!-- ============================================ -->
        <div id="tab-sec-batik-manes" class="dashboard-tab-content">
            <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Motif Batik Manes Bintan & Filosofi</h5>
                            <p>Pengaturan nama motif, foto kain, dan narasi filosofi 5 motif khas.</p>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Perubahan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label-custom">Judul Seksi Batik Manes</label>
                            <input type="text" name="batik_manes_title" class="form-control fw-bold" style="max-width: 400px;" value="{{ $content['batik_manes_title'] ?? 'BATIK MANES' }}">
                        </div>

                        <!-- 5 Motif Cards -->
                        <div class="row g-3">
                            @foreach($motifs as $m)
                            <div class="col-12">
                                <div class="motif-edit-card">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-3">
                                            <div class="visual-preview-frame mb-2" style="height: 120px;">
                                                <img id="motif_{{ $m['id'] }}_preview" src="{{ $m['image'] }}" alt="{{ $m['name'] }}">
                                            </div>
                                            <label class="form-label-custom" style="font-size: 11px;">Ganti Foto Motif:</label>
                                            <input type="file" name="motif_{{ $m['id'] }}_image_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'motif_{{ $m['id'] }}_preview')">
                                            <input type="hidden" name="motif_{{ $m['id'] }}_image" value="{{ $m['image'] }}">
                                        </div>
                                        <div class="col-md-9">
                                            <div class="mb-3">
                                                <label class="form-label-custom">Nama Motif #{{ $m['id'] }}</label>
                                                <input type="text" name="motif_{{ $m['id'] }}_name" class="form-control fw-bold" value="{{ $m['name'] }}" placeholder="Nama Motif...">
                                            </div>
                                            <div>
                                                <label class="form-label-custom">Makna Filosofi & Cerita Budaya</label>
                                                <textarea name="motif_{{ $m['id'] }}_philosophy" class="form-control" rows="3">{{ $m['philosophy'] }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn-primary-action">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- ============================================ -->
        <!-- HALAMAN TENTANG BATIK                       -->
        <!-- ============================================ -->
        @include('admin.partials.batik-information-editor')

        <!-- ============================================ -->
        <!-- TAB 4: KATALOG PRODUK                        -->
        <!-- ============================================ -->
        <div id="tab-sec-products" class="dashboard-tab-content">
            <!-- Header & Title Form -->
            <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Judul & Background Seksi Produk</h5>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Pengaturan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-5">
                                <label class="form-label-custom">Judul Seksi Produk</label>
                                <input type="text" name="products_section_title" class="form-control fw-bold" value="{{ $content['products_section_title'] ?? 'OUR PRODUCTS' }}">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label-custom">Background Seksi Produk</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="visual-preview-frame my-0" style="width: 80px; height: 48px; flex-shrink: 0;">
                                        <img id="products_bg_preview" src="{{ asset($mediaAssets['products_bg']) }}" alt="Background">
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" name="media_products_bg_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'products_bg_preview')">
                                        <input type="hidden" name="media_products_bg" value="{{ $mediaAssets['products_bg'] }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-2 pt-3 border-top">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Layanan Pesanan Khusus Motif & Seragam Custom</h6>
                                <p class="text-muted small mb-3">Kelola informasi layanan pesanan khusus kain batik, seragam instansi, busana, tas, topi, dan cinderamata custom.</p>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label-custom">Judul Pengumuman</label>
                                <input type="text" name="custom_order_title" class="form-control" value="{{ $content['custom_order_title'] ?? 'Menerima Pesanan Khusus Motif Custom' }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-custom">Keterangan Harga</label>
                                <input type="text" name="custom_order_price" class="form-control" value="{{ $content['custom_order_price'] ?? 'Disesuaikan / Fleksibel' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Deskripsi Pesanan Custom</label>
                                <textarea name="custom_order_desc" class="form-control" rows="2">{{ $content['custom_order_desc'] ?? 'Kami menerima pesanan kain batik, baju batik, tas, topi, dan aneka produk kreatif lainnya dengan motif custom dari Anda.' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Product Table CRUD -->
            <div class="card-custom">
                <div class="card-header-custom">
                    <div>
                        <h5>Daftar Katalog Produk Batik</h5>
                        <p>Kelola nama, kategori, harga, dan foto produk.</p>
                    </div>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        Tambah Produk Baru
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $p)
                            <tr>
                                <td><img src="{{ asset($p['image_url'] ?? $p['image']) }}" alt="{{ $p['name'] }}" class="product-thumb"></td>
                                <td><strong>{{ $p['name'] }}</strong></td>
                                <td><span class="text-secondary small">{{ $p['category'] }}</span></td>
                                <td class="fw-bold">{{ $p['price'] }}</td>
                                <td><span class="small">{{ $p['rating'] ?? '5.0' }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ $p['status'] ?? 'Tersedia' }}</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn-action me-1" title="Edit" onclick="openEditProductModal({{ $p['id'] }}, '{{ addslashes($p['name']) }}', '{{ $p['price'] }}', '{{ $p['category'] }}', '{{ $p['image_url'] ?? $p['image'] }}', '{{ $p['status'] ?? 'Tersedia' }}')"><i class="fas fa-pen"></i></button>
                                    <form action="{{ route('admin.products.delete', $p['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action text-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 5: WORKSHOP & NILAI SANGGAR              -->
        <!-- ============================================ -->
        <div id="tab-sec-workshop" class="dashboard-tab-content">
            <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.partials.workshop-packages-editor')

                <!-- Visi, Misi & HAKI -->
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Nilai Filosofi, Visi Misi & HAKI Sanggar</h5>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Perubahan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-3">
                            <label class="form-label-custom">Judul Seksi Nilai & Filosofi</label>
                            <input type="text" name="values_section_title" class="form-control fw-bold" value="{{ $content['values_section_title'] ?? 'NILAI & FILOSOFI SANGGAR' }}">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Judul Visi</label>
                                <input type="text" name="visi_title" class="form-control mb-2 fw-semibold" value="{{ $content['visi_title'] ?? 'VISI SANGGAR' }}">
                                <label class="form-label-custom">Isi Teks Visi</label>
                                <textarea name="visi_desc" class="form-control" rows="3">{{ $content['visi_desc'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Judul Misi</label>
                                <input type="text" name="misi_title" class="form-control mb-2 fw-semibold" value="{{ $content['misi_title'] ?? 'MISI SANGGAR' }}">
                                <label class="form-label-custom">Isi Teks Misi</label>
                                <textarea name="misi_desc" class="form-control" rows="3">{{ $content['misi_desc'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div>
                            <label class="form-label-custom">Judul Motif & Indikasi Geografis (HAKI)</label>
                            <input type="text" name="haki_title" class="form-control mb-2 fw-semibold" value="{{ $content['haki_title'] ?? 'MOTIF BATIK MANES & INDIKASI GEOGRAFIS (IG)' }}">
                            <label class="form-label-custom">Isi Teks HAKI</label>
                            <textarea name="haki_desc" class="form-control" rows="3">{{ $content['haki_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- ============================================ -->
        <!-- TAB 6: EVENT & DOKUMENTASI                   -->
        <!-- ============================================ -->
        <div id="tab-sec-events" class="dashboard-tab-content">
            <!-- Header Section Form -->
            <form action="{{ route('admin.content.update') }}" method="POST" class="mb-4">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Judul Seksi Event</h5>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Judul
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Judul Seksi Event</label>
                                <input type="text" name="events_section_title" class="form-control fw-bold" value="{{ $content['events_section_title'] ?? 'EVENT & KEGIATAN' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Sub-judul Keterangan</label>
                                <input type="text" name="events_section_subtitle" class="form-control" value="{{ $content['events_section_subtitle'] ?? '' }}">
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Event Cards CRUD -->
            <div class="card-custom">
                <div class="card-header-custom">
                    <div>
                        <h5>Daftar Event & Kegiatan Sanggar</h5>
                        <p>Dokumentasi pameran dan agenda eduwisata.</p>
                    </div>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addEventModal">
                        Tambah Event Baru
                    </button>
                </div>
                <div class="card-body-custom">
                    <div class="row g-3">
                        @foreach($events as $e)
                        <div class="col-md-6">
                            <form action="{{ route('admin.events.update', $e['id']) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="border rounded-2 p-3 bg-white h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                        <strong class="text-dark">Event #{{ $e['id'] }}</strong>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="small text-muted">Tahun:</span>
                                            <input type="text" name="year" class="form-control form-control-sm text-center fw-bold" style="width: 80px;" value="{{ $e['year'] }}">
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-5">
                                            <div class="visual-preview-frame mb-2" style="height: 110px;">
                                                <img id="event_preview_{{ $e['id'] }}" src="{{ asset($e['image_url'] ?? $e['image']) }}" alt="{{ $e['title'] }}">
                                            </div>
                                            <label class="form-label-custom" style="font-size: 11px;">Ganti Foto:</label>
                                            <input type="file" name="image_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewImg(this, 'event_preview_{{ $e['id'] }}')">
                                            <input type="hidden" name="image_url" value="{{ $e['image_url'] ?? $e['image'] }}">
                                            <input type="hidden" name="month" value="{{ $e['month'] ?? 'EVENT' }}">
                                            <input type="hidden" name="day" value="{{ $e['day'] ?? '01' }}">
                                        </div>
                                        <div class="col-md-7">
                                            <div class="mb-2">
                                                <label class="form-label-custom">Judul Event</label>
                                                <input type="text" name="title" class="form-control form-control-sm fw-bold" value="{{ $e['title'] }}" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label-custom">Lokasi Mitra</label>
                                                <input type="text" name="location" class="form-control form-control-sm" value="{{ $e['location'] }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-custom">Deskripsi</label>
                                                <textarea name="desc" class="form-control form-control-sm" rows="2" required>{{ $e['desc'] }}</textarea>
                                            </div>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="submit" class="btn btn-sm btn-dark rounded-1 px-3">Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <form action="{{ route('admin.events.delete', $e['id']) }}" method="POST" class="mt-2 text-end" onsubmit="return confirm('Hapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-1">Hapus Event</button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 7: GALERI                                -->
        <!-- ============================================ -->
        <div id="tab-sec-gallery" class="dashboard-tab-content">
            <!-- Header & Background Settings Form -->
            <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Judul & Background Seksi Galeri</h5>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Pengaturan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-4">
                            <div class="col-md-5">
                                <label class="form-label-custom">Judul Seksi Galeri</label>
                                <input type="text" name="gallery_section_title" class="form-control fw-bold" value="{{ $content['gallery_section_title'] ?? 'GALERI' }}" placeholder="GALERI">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label-custom">Foto Latar Belakang Galeri</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="visual-preview-frame my-0" style="width: 80px; height: 48px; flex-shrink: 0;">
                                        <img id="gallery_bg_preview" src="{{ asset($content['media_gallery_bg'] ?? '/assets/workshop_event.png') }}" alt="Background">
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" name="media_gallery_bg_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewGalleryBgImg(this)">
                                        <input type="text" name="media_gallery_bg" class="form-control form-control-sm" value="{{ $content['media_gallery_bg'] ?? '/assets/workshop_event.png' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Gallery Photos Management Card -->
            <div class="card-custom">
                <div class="card-header-custom">
                    <div>
                        <h5>Daftar Foto Galeri</h5>
                        <p>Unggah foto karya dan kegiatan sanggar.</p>
                    </div>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
                        Upload Foto Baru
                    </button>
                </div>
                <div class="card-body-custom">
                    <div class="row g-3">
                        @forelse($galleries as $gal)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="card h-100 border rounded-2 overflow-hidden bg-white">
                                <div style="position: relative; width: 100%; aspect-ratio: 4/3; background: #0f172a; overflow: hidden;">
                                    <img src="{{ asset(ltrim($gal->image_url ?? $gal->image, '/')) }}" alt="Foto Galeri" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div class="p-2 d-flex align-items-center justify-content-between border-top">
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-1 px-2 py-1" style="font-size: 11px;" onclick="openEditGalleryModal('{{ $gal->id }}', '{{ addslashes($gal->image_url ?? $gal->image) }}')">
                                        Ganti Foto
                                    </button>
                                    <form action="{{ route('admin.galleries.delete', $gal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-1 px-2 py-1" style="font-size: 11px;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-4 text-muted">
                            <p class="mb-0 small">Belum ada foto galeri yang diunggah.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 8: FAQ (TANYA JAWAB)                      -->
        <!-- ============================================ -->
        <div id="tab-sec-faqs" class="dashboard-tab-content">
            <!-- Header Section Form -->
            <form action="{{ route('admin.content.update') }}" method="POST" class="mb-4">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Judul Seksi FAQ</h5>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Judul
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Judul Seksi Pertanyaan Umum (FAQ)</label>
                                <input type="text" name="faq_section_title" class="form-control fw-bold" value="{{ $content['faq_section_title'] ?? 'PERTANYAAN UMUM (FAQ)' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Path / URL Foto Latar Seksi FAQ</label>
                                <input type="text" name="media_contact_bg" class="form-control" value="{{ $mediaAssets['contact_bg'] }}">
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- FAQ Table CRUD -->
            <div class="card-custom">
                <div class="card-header-custom">
                    <div>
                        <h5>Daftar Pertanyaan Umum (FAQ)</h5>
                        <p>Kelola pertanyaan dan jawaban accordion FAQ di website.</p>
                    </div>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                        Tambah FAQ Baru
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th style="width: 300px;">Pertanyaan</th>
                                <th>Jawaban Lengkap</th>
                                <th class="text-end" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($faqs as $f)
                            <tr>
                                <td class="fw-bold">{{ $f['id'] }}</td>
                                <td><strong>{{ $f['question'] }}</strong></td>
                                <td class="text-secondary">{{ $f['answer'] }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn-action me-1" title="Edit" onclick="openEditFaqModal({{ $f['id'] }}, '{{ addslashes($f['question']) }}', '{{ addslashes($f['answer']) }}')"><i class="fas fa-pen"></i></button>
                                    <form action="{{ route('admin.faqs.delete', $f['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus FAQ ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action text-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 9: KONTAK, SOSMED & PETA                 -->
        <!-- ============================================ -->
        <div id="tab-sec-contact" class="dashboard-tab-content">
            <form action="{{ route('admin.content.update') }}" method="POST">
                @csrf
                <div class="card-custom">
                    <div class="card-header-custom">
                        <div>
                            <h5>Kontak Resmi, Sosial Media & Lokasi Peta</h5>
                            <p>Pengaturan nomor WhatsApp, email, tautan media sosial, dan Google Maps.</p>
                        </div>
                        <button type="submit" class="btn-primary-action">
                            Simpan Perubahan
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-4">
                            <div class="col-lg-7">
                                <div class="mb-3">
                                    <label class="form-label-custom">Judul Formulir Kontak</label>
                                    <input type="text" name="contact_section_title" class="form-control fw-bold" value="{{ $content['contact_section_title'] ?? 'KIRIM PESAN & FEEDBACK' }}">
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Nomor WhatsApp Resmi</label>
                                        <input type="text" name="whatsapp_number" class="form-control fw-bold" value="{{ $content['whatsapp_number'] ?? '+62 851-7991-5856' }}">
                                        <span class="form-hint">Format: +62 851-7991-5856</span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Email Resmi Sanggar</label>
                                        <input type="email" name="contact_email" class="form-control" value="{{ $content['contact_email'] ?? 'rumahbatikbintan@gmail.com' }}">
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label-custom">URL Instagram</label>
                                        <input type="text" name="instagram_url" class="form-control" value="{{ $content['instagram_url'] ?? 'https://www.instagram.com/rumahbatik_bintan?utm_source=ig_web_button_share_sheet&igsi=ZDNlZDc0MzIxNw==' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-custom">URL YouTube</label>
                                        <input type="text" name="youtube_url" class="form-control" value="{{ $content['youtube_url'] ?? 'https://youtube.com/@rumahbatikbintan?si=iLgcUodFtjie7UJV' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-custom">URL Facebook</label>
                                        <input type="text" name="facebook_url" class="form-control" value="{{ $content['facebook_url'] ?? 'https://facebook.com' }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-custom">Alamat Fisik Sanggar</label>
                                    <input type="text" name="address" class="form-control" value="{{ $content['address'] ?? 'Desa Wisata Ekang Anculai, Kec. Teluk Sebong, Kabupaten Bintan, Kepulauan Riau 29152' }}">
                                </div>

                                <div>
                                    <label class="form-label-custom">Link Embed Google Maps (iframe src)</label>
                                    <input type="text" name="maps_embed_url" class="form-control" value="{{ $content['maps_embed_url'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="visual-upload-box">
                                    <label class="form-label-custom mb-2">Preview Peta Google Maps</label>
                                    <iframe 
                                        src="{{ $content['maps_embed_url'] ?? 'https://maps.google.com/maps?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan&t=&z=14&ie=UTF8&iwloc=&output=embed' }}" 
                                        width="100%" 
                                        height="200" 
                                        style="border:0; border-radius: 6px;" 
                                        allowfullscreen="" 
                                        loading="lazy">
                                    </iframe>
                                    <div class="mt-3 p-2 bg-light rounded border">
                                        <small class="d-block text-dark fw-bold" style="font-size: 11px;">Alamat:</small>
                                        <small class="text-muted" style="font-size: 11px;">{{ $content['address'] ?? 'Desa Wisata Ekang Anculai, Bintan' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- ============================================ -->
        <!-- TAB 10: RESERVASI WORKSHOP                   -->
        <!-- ============================================ -->
        <div id="tab-reservations-table" class="dashboard-tab-content">
            <div class="card-custom">
                <div class="card-header-custom">
                    <div>
                        <h5>Data Pendaftar Workshop Eduwisata</h5>
                        <p>Daftar reservasi kelas membatik dari pengunjung website.</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-nowrap" style="min-width: 140px;">Kode</th>
                                <th style="min-width: 160px;">Nama Pemesan</th>
                                <th class="text-nowrap" style="min-width: 130px;">WhatsApp</th>
                                <th style="min-width: 190px;">Paket Pilihan</th>
                                <th class="text-nowrap" style="min-width: 110px;">Tanggal</th>
                                <th class="text-nowrap" style="min-width: 90px;">Peserta</th>
                                <th class="text-nowrap" style="min-width: 140px;">Status</th>
                                <th class="text-end text-nowrap" style="min-width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $r)
                            <tr>
                                <td class="text-nowrap">
                                    <code style="font-size: 11.5px; font-weight: 700; color: #0f172a; background: #f1f5f9; padding: 4px 8px; border-radius: 4px; border: 1px solid #e2e8f0;">{{ $r['code'] ?? 'RES-'.$r['id'] }}</code>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 13px;">{{ $r['name'] }}</div>
                                    @if(!empty($r['email']))
                                        <small class="text-muted d-block" style="font-size: 11px;">{{ $r['email'] }}</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $r['phone']) }}" target="_blank" class="fw-semibold text-dark text-decoration-none" style="font-size: 12.5px;">
                                        <i class="fab fa-whatsapp text-success me-1"></i>{{ $r['phone'] }}
                                    </a>
                                </td>
                                <td>
                                    <span class="text-secondary small d-block" style="font-size: 12px; line-height: 1.35;">{{ $r['package'] }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <span class="fw-medium text-dark" style="font-size: 12.5px;">{{ $r['date'] }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 11.5px; font-weight: 600;">
                                        {{ preg_match('/[0-9]+/', $r['participants'], $m) ? $m[0] . ' Orang' : $r['participants'] }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <form action="{{ route('admin.reservations.status', $r['id']) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm fw-semibold" style="font-size: 11.5px; padding: 4px 8px; border-radius: 5px; cursor: pointer; {{ $r['status'] == 'Terkonfirmasi' ? 'color: #15803d; background-color: #f0fdf4; border-color: #bbf7d0;' : ($r['status'] == 'Selesai' ? 'color: #1e40af; background-color: #eff6ff; border-color: #bfdbfe;' : ($r['status'] == 'Batal' ? 'color: #b91c1c; background-color: #fef2f2; border-color: #fecaca;' : 'color: #854d0e; background-color: #fefce8; border-color: #fef08a;')) }}" onchange="this.form.submit()">
                                            <option value="Menunggu" {{ $r['status'] == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="Terkonfirmasi" {{ $r['status'] == 'Terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                                            <option value="Selesai" {{ $r['status'] == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Batal" {{ $r['status'] == 'Batal' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        @php
                                            $rawCustPhone = preg_replace('/[^0-9]/', '', $r['phone']);
                                            $cleanCustPhone = str_starts_with($rawCustPhone, '0') ? '62' . substr($rawCustPhone, 1) : $rawCustPhone;
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanCustPhone }}?text=Halo%20{{ urlencode($r['name']) }},%20kami%20dari%20Rumah%20Batik%20Bintan%20mengonfirmasi%20reservasi%20workshop%20Anda." target="_blank" class="btn btn-sm btn-outline-success rounded-1 px-2 py-1" style="font-size: 11px; font-weight: 600;" title="Kirim Pesan WhatsApp">
                                            <i class="fab fa-whatsapp me-1"></i>WA
                                        </a>
                                        <form action="{{ route('admin.reservations.delete', $r['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data reservasi {{ $r['code'] ?? $r['id'] }} dari database?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-1 px-2 py-1" style="font-size: 11px;" title="Hapus Reservasi"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($reservations->isEmpty())
                            <tr><td colspan="8" class="text-center text-muted py-4 small">Belum ada data pendaftar workshop.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 11: PESAN MASUK                          -->
        <!-- ============================================ -->
        <div id="tab-messages-table" class="dashboard-tab-content">
            <div class="card-custom">
                <div class="card-header-custom">
                    <div>
                        <h5>Kotak Pesan Masuk</h5>
                        <p>Pesan dan pertanyaan dari formulir kontak website.</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-nowrap" style="min-width: 180px;">Pengirim</th>
                                <th style="min-width: 180px;">Subjek</th>
                                <th>Isi Pesan</th>
                                <th class="text-nowrap" style="min-width: 130px;">Waktu</th>
                                <th class="text-end text-nowrap" style="min-width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($messages as $m)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 13px;">{{ $m['sender_name'] ?? $m['name'] }}</div>
                                    <small class="text-muted d-block" style="font-size: 11px;">{{ $m['email'] }}</small>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark d-block" style="font-size: 12.5px;">{{ $m['subject'] }}</span>
                                </td>
                                <td style="max-width: 320px;" class="text-secondary small">
                                    <div style="line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $m['message'] }}</div>
                                </td>
                                <td class="text-nowrap">
                                    <small class="text-muted" style="font-size: 11.5px;">{{ $m['created_at'] ? $m['created_at']->format('d M Y H:i') : ($m['date'] ?? '-') }}</small>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="mailto:{{ $m['email'] }}" class="btn btn-sm btn-outline-secondary rounded-1 px-2 py-1" style="font-size: 11px; font-weight: 600;" title="Balas Email">
                                            <i class="fas fa-reply me-1"></i>Balas
                                        </a>
                                        <form action="{{ route('admin.messages.delete', $m['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesan dari {{ addslashes($m['sender_name'] ?? $m['name']) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-1 px-2 py-1" style="font-size: 11px;" title="Hapus Pesan"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($messages->isEmpty())
                            <tr><td colspan="5" class="text-center text-muted py-4 small">Belum ada pesan masuk.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- TAB 12: KEAMANAN & PASSWORD ADMIN            -->
        <!-- ============================================ -->
        <div id="tab-security-settings" class="dashboard-tab-content">
            <div class="card-custom" style="max-width: 600px;">
                <div class="card-header-custom">
                    <div>
                        <h5>Pengaturan Keamanan Akun</h5>
                        <p>Perbarui email resmi login dan kata sandi admin.</p>
                    </div>
                </div>
                <div class="card-body-custom">
                    <form action="{{ route('admin.security.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Email Resmi Admin<span class="req">*</span></label>
                            <input type="email" name="new_email" class="form-control" value="{{ env('ADMIN_EMAIL', 'officialrumahbatik@gmail.com') }}" required>
                            <span class="form-hint">Email ini digunakan sebagai kredensial login utama.</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom">Password Lama (Konfirmasi)<span class="req">*</span></label>
                            <input type="password" name="current_password" class="form-control" placeholder="Masukkan password saat ini..." required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Password Baru (Opsional)</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Konfirmasi Password Baru</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password...">
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-action">
                            Simpan Perubahan Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- ============================================ -->
    <!-- MODALS                                       -->
    <!-- ============================================ -->
    <!-- MODAL TAMBAH PRODUK BARU -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" style="font-size: 15px; color: var(--primary);">Tambah Produk Batik Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="status" value="Tersedia">
                        <div class="mb-3">
                            <label class="form-label-custom">Nama Produk Batik</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Kemeja Batik Manes Daun Sireh" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Kategori Produk</label>
                            <select name="category" class="form-select" required>
                                <option value="">Pilih Kategori...</option>
                                <option value="Kemeja Pria">Kemeja Pria</option>
                                <option value="Pakaian Kimono">Pakaian Kimono</option>
                                <option value="Kain Batik Tulis">Kain Batik Tulis</option>
                                <option value="Aksesoris">Aksesoris Batik</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Harga Produk</label>
                            <input type="text" name="price" class="form-control" placeholder="Contoh: Rp 350.000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Upload Foto Produk</label>
                            <input type="file" name="image_file" class="form-control mb-1" accept="image/*" onchange="previewAddProductImg(this)">
                            <small class="text-muted d-block mb-2">Format: JPG, PNG, WEBP</small>
                            <div id="add_product_preview_wrap" style="display:none;" class="mb-2">
                                <img id="add_product_preview_img" src="" alt="Preview" style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid var(--gray-300);">
                            </div>
                            <input type="text" name="image_url" class="form-control form-control-sm" placeholder="Atau URL: /assets/product_kimono_orange.png">
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Simpan Produk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT PRODUK -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark" style="font-size: 15px;">Edit Data Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editProductForm" method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="Tersedia">
                        <div class="mb-3">
                            <label class="form-label-custom">Nama Produk Batik</label>
                            <input type="text" name="name" class="form-control" id="edit_product_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Kategori Produk</label>
                            <select name="category" class="form-select" id="edit_product_category">
                                <option value="Kemeja Pria">Kemeja Pria</option>
                                <option value="Pakaian Kimono">Pakaian Kimono</option>
                                <option value="Aksesoris">Aksesoris</option>
                                <option value="Kain Batik Tulis">Kain Batik Tulis</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Harga Produk</label>
                            <input type="text" name="price" class="form-control" id="edit_product_price" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Foto Produk</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img id="edit_product_img_preview" src="" alt="Preview" class="rounded-1 border" style="width: 50px; height: 50px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <input type="file" name="image_file" class="form-control form-control-sm mb-1" accept="image/*" onchange="previewEditProductImg(this)">
                                    <input type="hidden" name="image_url" id="edit_product_image">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH EVENT BARU -->
    <div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" style="font-size: 15px; color: var(--primary);">Tambah Event / Kegiatan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="month" value="EVENT">
                        <input type="hidden" name="day" value="01">
                        <div class="mb-3">
                            <label class="form-label-custom">Judul Event / Kegiatan</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Pameran Batik Manes Bintan 2026" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Tahun Event</label>
                            <input type="text" name="year" class="form-control" placeholder="Contoh: Tahun 2026" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Lokasi / Mitra Kegiatan</label>
                            <input type="text" name="location" class="form-control" placeholder="Contoh: Hotel Nirwana Bintan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Upload Foto Event</label>
                            <input type="file" name="image_file" class="form-control mb-1" accept="image/*" onchange="previewAddEventImg(this)">
                            <div id="add_event_preview_wrap" style="display:none;" class="mb-2">
                                <img id="add_event_preview_img" src="" alt="Preview" style="width: 100%; height: 130px; object-fit: cover; border-radius: 4px; border: 1px solid var(--gray-300);">
                            </div>
                            <input type="text" name="image_url" class="form-control form-control-sm" placeholder="Atau URL: /assets/workshop_event.png">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Deskripsi Singkat</label>
                            <textarea name="desc" class="form-control" rows="3" placeholder="Tuliskan deskripsi..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Simpan Event</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH FAQ -->
    <div class="modal fade" id="addFaqModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" style="font-size: 15px; color: var(--primary);">Tambah Pertanyaan FAQ Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.faqs.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Pertanyaan FAQ</label>
                            <input type="text" name="question" class="form-control" placeholder="Contoh: Apakah ada diskon untuk rombongan sekolah?" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Jawaban FAQ</label>
                            <textarea name="answer" class="form-control" rows="4" placeholder="Tuliskan jawaban..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Simpan FAQ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH FOTO GALERI -->
    <div class="modal fade" id="addGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" style="font-size: 15px; color: var(--primary);">Upload Foto Galeri Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Pilih File Foto</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*" onchange="previewAddGalleryImg(this)">
                            <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP (Maksimal 10MB)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Atau Masukkan URL Gambar (Opsional)</label>
                            <input type="text" name="image_url" id="add_gallery_url_input" class="form-control" placeholder="Contoh: /assets/activity_1.png" onchange="previewAddGalleryUrl(this.value)">
                        </div>
                        <div class="mb-3" id="add_gallery_preview_wrap" style="display:none;">
                            <label class="form-label-custom">Preview Foto:</label>
                            <img id="add_gallery_preview_img" src="" alt="Preview" style="width: 100%; height: 160px; object-fit: cover; border-radius: 4px; border: 1px solid var(--gray-300);">
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Upload Foto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT FOTO GALERI -->
    <div class="modal fade" id="editGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark" style="font-size: 15px;">Ganti Foto Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editGalleryForm" method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label-custom">Foto Saat Ini</label>
                            <img id="edit_gallery_current_img" src="" alt="Current" style="width: 100%; height: 160px; object-fit: cover; border-radius: 4px; border: 1px solid var(--gray-300); margin-bottom: 8px; display: block;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Pilih File Baru</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*" onchange="previewEditGalleryImg(this)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Atau Ganti URL Gambar</label>
                            <input type="text" name="image_url" id="edit_gallery_image_url" class="form-control">
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Simpan Foto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT FAQ -->
    <div class="modal fade" id="editFaqModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark" style="font-size: 15px;">Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editFaqForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label-custom">Pertanyaan FAQ</label>
                            <input type="text" name="question" class="form-control" id="edit_faq_question" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Jawaban FAQ</label>
                            <textarea name="answer" class="form-control" id="edit_faq_answer" rows="4" required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-1 px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-primary-action">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/admin-batik-information.js') }}" defer></script>

    <!-- JS TAB SWITCHER LOGIC -->
    <script>
        const titles = {
            'overview': { title: 'Ringkasan Overview', subtitle: 'Panel kontrol dan pengelolaan konten Rumah Batik Bintan' },
            'sec-hero': { title: 'Hero & Banner Utama', subtitle: 'Atur headline, slogan, tombol aksi & foto slideshow banner' },
            'sec-about': { title: 'Tentang Kami (Profil)', subtitle: 'Atur sejarah perintisan, pendiri sanggar & foto profil' },
            'sec-batik-information': { title: 'Halaman Tentang Batik', subtitle: 'Atur cerita, foto motif cap & proses pembuatan batik' },
            'sec-batik-manes': { title: 'Motif Batik Manes', subtitle: 'Atur nama motif, foto kain batik & makna filosofi budaya' },
            'sec-products': { title: 'Katalog Produk Batik', subtitle: 'Kelola judul seksi, harga, rating & foto katalog produk' },
            'sec-workshop': { title: 'Workshop & Nilai Sanggar', subtitle: 'Atur tiga paket workshop, kemitraan, visi, misi & HAKI' },
            'sec-events': { title: 'Event & Kegiatan', subtitle: 'Kelola dokumentasi pameran dan agenda eduwisata' },
            'sec-gallery': { title: 'Galeri Foto', subtitle: 'Unggah dan kelola foto karya serta suasana sanggar' },
            'sec-faqs': { title: 'Tanya Jawab (FAQ)', subtitle: 'Kelola pertanyaan dan jawaban yang sering diajukan pengunjung' },
            'sec-contact': { title: 'Kontak & Lokasi', subtitle: 'Atur nomor WhatsApp, email, media sosial & Google Maps' },
            'sec-translations': { title: 'Bahasa Website', subtitle: 'Terjemahan konten untuk pengunjung internasional' },
            'sec-feedback': { title: 'Ulasan Pengunjung', subtitle: 'Kelola ringkasan ulasan, sumber, urutan, dan visibilitas' },
            'reservations-table': { title: 'Reservasi Workshop', subtitle: 'Daftar permintaan reservasi paket workshop dari website' },
            'messages-table': { title: 'Kotak Pesan Masuk', subtitle: 'Pesan dan pertanyaan yang dikirim pengunjung website' },
            'security-settings': { title: 'Keamanan Akun Admin', subtitle: 'Perbarui email resmi login dan kata sandi admin' }
        };

        function switchTab(tabId) {
            const translationAlert = document.querySelector('[data-translation-alert]');
            if (translationAlert) translationAlert.hidden = tabId === 'sec-translations';
            if (tabId !== 'sec-translations') {
                const url = new URL(window.location.href);
                ['translations', 'translation_locale', 'translation_group'].forEach(key => url.searchParams.delete(key));
                if (url.href !== window.location.href) {
                    window.history.replaceState(window.history.state, '', url.href);
                }
            }

            // Hide all tabs
            document.querySelectorAll('.dashboard-tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            // Remove active class from menu items
            document.querySelectorAll('.sidebar-menu-item').forEach(item => {
                item.classList.remove('active');
            });

            // Show target tab
            const targetTab = document.getElementById('tab-' + tabId);
            if (targetTab) {
                targetTab.classList.add('active');
            }

            // Highlight target menu
            const targetMenu = document.getElementById('menu-' + tabId);
            if (targetMenu) {
                targetMenu.classList.add('active');
            }

            // Update Header Title & Subtitle
            if (titles[tabId]) {
                document.getElementById('page-title').innerText = titles[tabId].title;
                document.getElementById('page-subtitle').innerText = titles[tabId].subtitle;
            }

            // Smooth Scroll to Top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        @if(session('feedback_open') || old('_feedback_editor'))
        switchTab('sec-feedback');
        @endif

        function previewImg(input, targetId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(targetId);
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewAddProductImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('add_product_preview_img').src = e.target.result;
                    document.getElementById('add_product_preview_wrap').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewEditProductImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('edit_product_img_preview').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewAddEventImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('add_event_preview_img').src = e.target.result;
                    document.getElementById('add_event_preview_wrap').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openEditGalleryModal(id, imageUrl) {
            document.getElementById('editGalleryForm').action = '/admin/galleries/' + id;
            document.getElementById('edit_gallery_image_url').value = imageUrl;
            document.getElementById('edit_gallery_current_img').src = imageUrl;

            const modal = new bootstrap.Modal(document.getElementById('editGalleryModal'));
            modal.show();
        }

        function previewAddGalleryImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('add_gallery_preview_img').src = e.target.result;
                    document.getElementById('add_gallery_preview_wrap').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewAddGalleryUrl(url) {
            if (url && url.trim() !== '') {
                document.getElementById('add_gallery_preview_img').src = url;
                document.getElementById('add_gallery_preview_wrap').style.display = 'block';
            }
        }

        function previewGalleryBgImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('gallery_bg_preview').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewEditGalleryImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('edit_gallery_current_img').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openEditFaqModal(id, question, answer) {
            document.getElementById('editFaqForm').action = '/admin/faqs/' + id;
            document.getElementById('edit_faq_question').value = question;
            document.getElementById('edit_faq_answer').value = answer;

            const modal = new bootstrap.Modal(document.getElementById('editFaqModal'));
            modal.show();
        }

        function openEditProductModal(id, name, price, category, image, status) {
            document.getElementById('editProductForm').action = '/admin/products/' + id;
            document.getElementById('edit_product_name').value = name;
            document.getElementById('edit_product_price').value = price;
            document.getElementById('edit_product_category').value = category;
            document.getElementById('edit_product_image').value = image;
            document.getElementById('edit_product_img_preview').src = image;

            const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
            modal.show();
        }

        // ===========================
        // MOBILE SIDEBAR TOGGLE
        // ===========================
        (function() {
            var sidebar = document.querySelector('.admin-sidebar');
            var overlay = document.getElementById('adminSidebarOverlay');
            var toggleBtn = document.getElementById('adminSidebarToggle');

            function openAdminSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeAdminSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    if (sidebar.classList.contains('open')) {
                        closeAdminSidebar();
                    } else {
                        openAdminSidebar();
                    }
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeAdminSidebar);
            }

            document.querySelectorAll('.sidebar-menu-item').forEach(function(item) {
                item.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        closeAdminSidebar();
                    }
                });
            });
        })();
    </script>
</body>
</html>
