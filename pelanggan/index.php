<?php
session_start();
error_reporting(0);
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION['pelanggan'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>Jasa Editing Ell | Pelanggan</title>

    <script>
        (() => {
            'use strict';
            document.documentElement.setAttribute('data-bs-theme', 'dark');
            document.documentElement.style.colorScheme = 'dark';
        })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="dark" />
    <meta name="theme-color" content="#563DBA" />

    <link rel="preload" href="../assets/css/adminlte.css" as="style" />

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
        crossorigin="anonymous" />

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />

    <link rel="stylesheet" href="../assets/css/adminlte.css" />

    <style>
        :root {
            --midnight-purple: #0C0729;
            --dark-purple: #211348;
            --royal-purple: #563DBA;
            --royal-light: #7058D6;
            --lavender: #AFA0F5;
            --purple-border: #7259D1;
        }

        /* Background utama */
        html,
        body,
        .app-wrapper,
        .app-main,
        .content-wrapper,
        .app-content {
            background: var(--midnight-purple) !important;
            color: #ffffff !important;
        }

        /* Header gradasi */
        .app-header {
            background: linear-gradient(
                100deg,
                var(--dark-purple),
                var(--royal-purple),
                #38247D
            ) !important;
            border-bottom: 2px solid var(--purple-border) !important;
            box-shadow: 0 3px 12px rgba(86, 61, 186, 0.25);
        }

        .app-header .nav-link,
        .app-header .navbar-nav {
            color: #ffffff !important;
        }

        .app-header .nav-link:hover {
            color: var(--lavender) !important;
        }

        /* Sidebar gradasi */
        .app-sidebar {
            background: linear-gradient(
                180deg,
                var(--royal-purple),
                var(--dark-purple) 55%,
                var(--midnight-purple)
            ) !important;
            color: #ffffff !important;
        }

        .sidebar-brand {
            background: var(--royal-purple) !important;
            border-bottom: 1px solid var(--lavender) !important;
        }

        .sidebar-brand .brand-link {
            color: #ffffff !important;
        }

        .brand-image {
            width: 35px;
            height: 35px;
            object-fit: contain;
        }

        /* Menu sidebar */
        .sidebar-menu .nav-link {
            color: #E4DFFF !important;
            border-radius: 8px;
            margin: 4px 8px;
            transition: 0.2s;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(175, 160, 245, 0.2) !important;
            color: #ffffff !important;
        }

        .sidebar-menu .nav-link.active {
            background: linear-gradient(
                100deg,
                #7058D6,
                #563DBA
            ) !important;
            color: #ffffff !important;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar-menu .nav-icon,
        .sidebar-menu .nav-header {
            color: var(--lavender) !important;
        }

        /* Card */
        .card {
            background: linear-gradient(
                135deg,
                #302064,
                var(--dark-purple),
                #261653
            ) !important;
            color: #ffffff !important;
            border: 1px solid var(--purple-border) !important;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background: linear-gradient(
                100deg,
                var(--royal-purple),
                var(--dark-purple)
            ) !important;
            color: #ffffff !important;
            border-bottom: 1px solid var(--purple-border) !important;
        }

        .card-footer {
            background: var(--dark-purple) !important;
            color: #ffffff !important;
            border-top: 1px solid var(--purple-border) !important;
        }

        /* Modal dan dropdown */
        .modal-content,
        .dropdown-menu {
            background: linear-gradient(
                135deg,
                var(--dark-purple),
                #302064
            ) !important;
            color: #ffffff !important;
            border: 1px solid var(--purple-border) !important;
        }

        .dropdown-item {
            color: #ffffff !important;
        }

        .dropdown-item:hover {
            background: var(--royal-purple) !important;
            color: #ffffff !important;
        }

        /* Form */
        .form-control,
        .form-select,
        textarea {
            background: var(--midnight-purple) !important;
            color: #ffffff !important;
            border: 1px solid var(--royal-purple) !important;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            background: #171039 !important;
            color: #ffffff !important;
            border-color: var(--lavender) !important;
            box-shadow: 0 0 0 0.2rem rgba(86, 61, 186, 0.3) !important;
        }

        .form-control::placeholder,
        textarea::placeholder {
            color: var(--lavender) !important;
            opacity: 0.8;
        }

        label {
            color: #E4DFFF;
        }

        /* Tabel */
        .table {
            color: #ffffff !important;
            --bs-table-bg: #211348;
            --bs-table-color: #ffffff;
            --bs-table-border-color: #563DBA;
            --bs-table-striped-bg: #302064;
            --bs-table-striped-color: #ffffff;
            --bs-table-hover-bg: #563DBA;
            --bs-table-hover-color: #ffffff;
        }

        .table thead th {
            background: var(--royal-purple) !important;
            color: #ffffff !important;
        }

        /* Tombol */
        .btn-primary {
            background: linear-gradient(
                110deg,
                #7058D6,
                var(--royal-purple)
            ) !important;
            border-color: var(--royal-light) !important;
            color: #ffffff !important;
        }

        .btn-primary:hover {
            background: #765FE0 !important;
            border-color: var(--lavender) !important;
        }

        .btn-outline-primary {
            color: var(--lavender) !important;
            border-color: var(--royal-purple) !important;
        }

        .btn-outline-primary:hover {
            background: var(--royal-purple) !important;
            color: #ffffff !important;
        }

        /* Link dan teks */
        a {
            --bs-link-color: var(--lavender);
            --bs-link-hover-color: #ffffff;
        }

        .text-primary {
            color: var(--lavender) !important;
        }

        /* Badge dan alert */
        .badge.bg-primary {
            background: var(--royal-purple) !important;
            color: #ffffff !important;
        }

        /* Footer */
        .app-footer {
            background: linear-gradient(
                90deg,
                var(--midnight-purple),
                var(--dark-purple),
                var(--royal-purple)
            ) !important;
            color: #ffffff !important;
            border-top: 1px solid var(--purple-border) !important;
        }

        .sidebar-wrapper .border-top {
            border-color: var(--lavender) !important;
        }

        /* Warna teks dan elemen umum */
        .text-dark {
            color: #ffffff !important;
        }

        .bg-white,
        .bg-light {
            background: var(--dark-purple) !important;
            color: #ffffff !important;
        }

        /* Tombol WhatsApp */
        .tombol-wa {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: #ffffff !important;
            padding: 12px 18px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            z-index: 9999;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tombol-wa:hover {
            background-color: #1ebe5d;
            color: #ffffff !important;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg">

    <div class="app-wrapper">

        <!-- Header -->
        <nav class="app-header navbar navbar-expand">
            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link"
                            data-lte-toggle="sidebar"
                            href="#"
                            role="button"
                            aria-label="Toggle sidebar">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">

                    <!-- Fullscreen -->
                    <li class="nav-item">
                        <a class="nav-link"
                            href="#"
                            data-lte-toggle="fullscreen"
                            aria-label="Toggle fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                        </a>
                    </li>

                    <!-- Mode warna -->
                    <li class="nav-item dropdown">
                        <a class="nav-link"
                            href="#"
                            id="bd-theme"
                            aria-label="Toggle color scheme"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-moon-fill"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="bd-theme"
                            style="--bs-dropdown-min-width: 8rem">
                            <li>
                                <span class="dropdown-item-text text-white">
                                    Royal Purple
                                </span>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Pelanggan -->
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <span class="d-none d-xl-inline">
                                <?= htmlspecialchars($_SESSION['nama']); ?> (Pelanggan)
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="../logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Keluar
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </div>
        </nav>

        <!-- Sidebar -->
        <aside class="app-sidebar shadow" data-bs-theme="dark">

            <div class="sidebar-brand">
                <a href="./" class="brand-link">
                    <img
                        src="../assets/img/logo-jasa-editing.png"
                        alt="Logo Jasa Editing Ell"
                        class="brand-image shadow"
                    />

                    <span class="brand-text fw-light">
                        Jasa Editing Ell
                    </span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2" aria-label="Main navigation">

                    <ul
                        class="nav sidebar-menu flex-column"
                        data-lte-toggle="treeview"
                        data-accordion="false"
                        id="navigation"
                    >

                        <li class="nav-item">
                            <a href="./" class="nav-link">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="?page=layanan" class="nav-link">
                                <i class="nav-icon bi bi-camera-reels"></i>
                                <p>Katalog Layanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="?page=portofolio" class="nav-link">
                                <i class="nav-icon bi bi-images"></i>
                                <p>Portofolio</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="?page=riwayat" class="nav-link">
                                <i class="nav-icon bi bi-clock-history"></i>
                                <p>Riwayat Pesanan</p>
                            </a>
                        </li>

                    </ul>

                    <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
                        <label style="color: white">Ver 1.0</label>
                    </div>

                </nav>
            </div>
        </aside>

        <!-- Konten halaman -->
        <?php
        require_once 'route.php';
        ?>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">
                Jasa Editing Ell
            </div>

            <strong>
                Copyright &copy; 2026
                <span class="text-decoration-none">Jasa Editing Ell</span>.
            </strong>

            All rights reserved.
        </footer>

    </div>

    <!-- Tombol WhatsApp -->
    <a
        href="https://wa.me/6285624214697?text=Halo%20Admin%20Jasa%20Editing%20Ell,%20saya%20ingin%20bertanya."
        target="_blank"
        rel="noopener noreferrer"
        class="tombol-wa"
    >
        <i class="bi bi-whatsapp"></i>
        Hubungi Admin
    </a>

    <!-- Script -->
    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous">
    </script>

    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous">
    </script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous">
    </script>

    <script src="../assets/js/adminlte.js"></script>

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };

        document.addEventListener('DOMContentLoaded', function () {

            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            const isMobile = window.innerWidth <= 992;

            if (
                sidebarWrapper &&
                globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }

        });
    </script>

</body>
</html>