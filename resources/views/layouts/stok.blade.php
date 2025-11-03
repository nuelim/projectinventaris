<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris Aset')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ... (Semua CSS Anda dari 'overview.blade.php' HARUS ADA DI SINI) ... */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Inter', sans-serif; background-color: #f4f7f6; color: #333; }
        .page-container { display: flex; flex-direction: column; min-height: 100vh; }
        .main-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 2.5rem; background-color: #ffffff; border-bottom: 1px solid #e0e0e0; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .header-left { display: flex; align-items: center; gap: 1.5rem; }
        .header-title { display: flex; align-items: center; gap: 0.5rem; font-size: 1.25rem; font-weight: 600; color: #222; }
        .header-title i { color: #6a1b9a; }
        .header-nav { display: flex; gap: 1rem; }
        .header-nav a { text-decoration: none; color: #555; font-weight: 500; padding: 0.5rem; border-radius: 6px; transition: background-color 0.2s; }
        .header-nav a:hover { background-color: #f1f1f1; color: #000; }
        .header-nav a.active { background-color: #f1f1f1; color: #000; }
        .header-right { display: flex; align-items: center; gap: 1.75rem; }
        .nav-icon { font-size: 1.4rem; color: #4a4a4a; cursor: pointer; position: relative; }
        .nav-icon:hover { color: #6a1b9a; }
        .logout-button { background: none; border: none; cursor: pointer; padding: 0; font-size: 1.4rem; color: #4a4a4a; }
        .logout-button:hover { color: #d32f2f; }
        .main-content { flex-grow: 1; padding: 2rem 2.5rem; }
        .copyright { font-size: 0.875rem; color: #6c757d; text-align: center; padding: 1.5rem; }

        /* Styling Dropdown Operasi */
        .header-nav .nav-item-dropdown { position: relative; display: flex; align-items: center; }
        .header-nav a.active-dropdown { color: #000; box-shadow: 0 4px 0 -2px #14b8a6; background-color: #f1f1f1; }
        .dropdown-menu { display: none; position: absolute; top: 100%; left: 0; background-color: #ffffff; border-radius: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.12); padding: 0.75rem; width: 240px; z-index: 10; border: 1px solid #e0e0e0; margin-top: 8px; }
        .dropdown-menu.show { display: block; }
        .dropdown-header { font-size: 0.8rem; font-weight: 600; color: #9ca3af; text-transform: uppercase; padding: 0.5rem 0.75rem; margin-top: 0.5rem; }
        .dropdown-header:first-child { margin-top: 0; }
        .dropdown-item { display: block; text-decoration: none; color: #333; font-weight: 500; padding: 0.6rem 0.75rem; border-radius: 6px; transition: background-color 0.2s; }
        .dropdown-item:hover { background-color: #f4f4f5; }

        /* CSS untuk Kartu Overview (dari file lama) */
        .sub-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-title { font-size: 2rem; font-weight: 700; }
        .search-bar { position: relative; }
        .search-bar i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; }
        .search-bar input { padding: 0.75rem 1rem 0.75rem 2.5rem; border: 1px solid #ccc; border-radius: 20px; width: 300px; font-size: 0.95rem; }
        .pagination { display: flex; align-items: center; font-size: 0.9rem; color: #555; }
        .pagination span { margin: 0 0.75rem; }
        .pagination-btn { background: none; border: 1px solid #ccc; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .pagination-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .content-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; }
        .info-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 1.5rem; }
        .card-header { font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; }
        .card-body { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .info-label { font-size: 0.9rem; font-weight: 600; padding: 0.5rem 0.75rem; border-radius: 8px; background-color: #f3e8ff; color: #581c87; }
        .info-link { text-decoration: none; color: #0d6efd; font-weight: 500; }
        .info-link span { display: inline-block; background-color: #e0e0e0; color: #333; font-weight: 600; border-radius: 50%; width: 24px; height: 24px; text-align: center; line-height: 24px; margin-left: 0.5rem; }
        .card-chart { height: 100px; }


        /* ============ CSS BARU UNTUK HALAMAN PENERIMAAN ============ */
        
        /* Bilah Aksi (Sub-header baru) */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .action-bar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .btn-primary {
            background-color: #7c3aed; /* Ungu */
            color: #ffffff;
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .btn-primary:hover { background-color: #6d28d9; }
        .page-title-simple {
            font-size: 1.75rem;
            font-weight: 600;
        }
        .search-bar-with-filter {
            position: relative;
        }
        .search-bar-with-filter input {
            padding: 0.6rem 1rem 0.6rem 2.5rem; /* Padding kiri untuk ikon search */
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.9rem;
            width: 250px;
        }
        .search-bar-with-filter i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        /* TODO: Tambahkan styling untuk filter "Penerimaan" jika diperlukan */

        .action-bar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #555;
        }
        .view-controls {
            display: flex;
            border: 1px solid #ccc;
            border-radius: 6px;
            overflow: hidden;
        }
        .view-btn {
            background: none; border: none; padding: 0.5rem; cursor: pointer;
            border-left: 1px solid #ccc;
        }
        .view-btn:first-child { border-left: none; }
        .view-btn.active {
            background-color: #e0e0e0;
            color: #000;
        }
        .icon-btn { font-size: 1.1rem; color: #555; cursor: pointer; }

        /* Kontainer Tabel */
        .table-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow-x: auto; /* Untuk responsif jika tabel terlalu lebar */
        }

        /* ... (Tambahkan ini di akhir blok <style> Anda) ... */

        /* ============ CSS BARU UNTUK TAMPILAN KANBAN ============ */
        
        /* Kontainer Kanban (disembunyikan secara default) */
        .kanban-container {
            display: none; /* Akan di-toggle oleh JS */
        }

        /* Grid 3 Kolom */
        .kanban-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        /* Kartu Kanban Individual */
        .kanban-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 1.25rem;
            position: relative; /* Untuk positioning status */
            border: 1px solid #e0e0e0;
        }

        /* Status (di kanan atas kartu) */
        .kanban-status {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            padding: 0.3rem 0.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: capitalize;
        }

        /* Referensi (Judul Kartu) */
        .kanban-card h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        /* Kontak */
        .kanban-card .kontak {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 1rem;
        }

        /* Tanggal */
        .kanban-card .tanggal {
            font-size: 0.9rem;
            color: #777;
        }
        
        /* Ubah Status "Siap" menjadi UNGU (sesuai permintaan kanban) */
        /* Ini akan menimpa .status-siap biru yang lama */
        .status-siap { 
            background-color: #f3e8ff; /* Ungu Muda */
            color: #581c87; /* Ungu Tua */
        }

        /* ... (Tambahkan ini di akhir blok <style> Anda) ... */

        /* ============ CSS BARU UNTUK FORM PENERIMAAN ============ */
        
        /* Kontainer Utama Form */
        .form-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e0e0e0;
        }

        /* 1. Bilah Aksi (Tombol & Status) */
        .form-action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e0e0e0;
        }
        .action-bar-left { display: flex; gap: 0.75rem; }
        .btn-secondary {
            background-color: #f4f4f5;
            color: #333;
            padding: 0.6rem 1rem;
            border: 1px solid #d4d4d8;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .btn-secondary:hover { background-color: #e4e4e7; }
        
        /* Status Pipeline */
        .status-pipeline { display: flex; align-items: center; }
        .pipeline-step {
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
            font-weight: 500;
            color: #6c757d;
            position: relative;
        }
        .pipeline-step.active {
            background-color: #f3e8ff; /* Ungu Muda */
            color: #581c87; /* Ungu Tua */
            border-radius: 6px;
        }
        .pipeline-step:not(:last-child)::after {
            content: "\f061"; /* Ikon panah kanan Font Awesome */
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 0.7rem;
            color: #adb5bd;
            margin-left: 1rem;
            margin-right: -0.5rem; /* Tarik step berikutnya agar lebih dekat */
        }

        /* 2. Header Formulir (Info Utama) */
        .form-header-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 kolom */
            gap: 1.5rem;
            padding: 1.5rem;
        }
        .form-field label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: #6c757d;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
        }
        .form-field span {
            display: block;
            font-size: 0.95rem;
            font-weight: 600;
            color: #333;
        }
        .form-field.referensi span {
            font-size: 1.5rem;
            font-weight: 700;
            color: #000;
        }

        /* 3. Navigasi Tab */
        .form-tabs {
            display: flex;
            gap: 0.5rem;
            padding: 0 1.5rem;
            border-bottom: 2px solid #e0e0e0;
        }
        .tab-item {
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            color: #555;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px; /* Menempel di atas border utama */
        }
        .tab-item.active {
            color: #6a1b9a; /* Ungu */
            border-bottom-color: #6a1b9a;
        }

        /* 4. Konten Tab */
        .tab-content {
            display: none; /* Disembunyikan, diatur oleh JS */
            padding: 1.5rem;
        }
        .tab-content.active {
            display: block; /* Ditampilkan jika aktif */
        }
        
        .empty-products {
            text-align: center;
            padding: 2.5rem;
            border: 2px dashed #e0e0e0;
            border-radius: 8px;
            background-color: #f8f9fa;
        }
        .empty-products p {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 1rem;
        }
        .add-product-link {
            color: #0d6efd;
            font-weight: 500;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .add-product-link:hover { text-decoration: underline; }

        /* 5. Info Lainnya (Penanggung Jawab) */
        .other-info-box {
            margin-top: 2rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
        }
        .other-info-box .title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #333;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e0e0e0;
            background-color: #f8f9fa;
        }
        .other-info-box .content {
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
        }
        .other-info-box .content i {
            font-size: 2.5rem; /* Ukuran ikon profil */
            color: #6c757d;
        }
        .other-info-box .content strong {
            display: block;
            margin-bottom: 0.2rem;
            color: #555;
        }

        /* 6. Catatan Textarea */
        .notes-textarea {
            width: 100%;
            height: 150px;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            resize: vertical;
        }

        /* 7. Footer (Chatter Log) */
        .chatter-container {
            padding: 1.5rem;
            background-color: #f8f9fa;
            border-top: 1px solid #e0e0e0;
            margin-top: 2rem;
        }
        .log-entry {
            display: flex;
            gap: 1rem;
        }
        .log-entry .avatar {
            font-size: 2.5rem; /* Ikon profil */
            color: #4a4a4a;
        }
        .log-content .user {
            font-weight: 600;
            color: #333;
        }
        .log-content .time {
            font-size: 0.8rem;
            color: #6c757d;
            margin-left: 0.5rem;
        }
        .log-message {
            font-size: 0.9rem;
            color: #555;
            background: #e9ecef;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            margin-top: 0.25rem;
            display: inline-block;
        }

        .form-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.95rem;
            border: 1px solid #ced4da;
            border-radius: 6px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #6a1b9a;
            box-shadow: 0 0 0 3px rgba(106, 27, 154, 0.2);
        }

        /* ============ CSS UNTUK TOMBOL AKSI (EDIT/DELETE) ============ */
        .btn-edit, .btn-delete {
            background: none;
            border: none;
            cursor: pointer;
            text-decoration: none;
            padding: 0.3rem 0.5rem;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        .btn-edit { color: #0d6efd; /* Biru */ }
        .btn-edit:hover { background-color: #dbeafe; }
        
        .btn-delete { color: #dc3545; /* Merah */ }
        .btn-delete:hover { background-color: #fee2e2; }

        .kanban-actions {
            border-top: 1px solid #eee;
            margin-top: 1rem;
            padding-top: 1rem;
            display: flex;
            justify-content: space-between;
        }

        /* ============ CSS BARU UNTUK FORM PRODUK ============ */
        .form-header-product {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 2rem;
            padding: 1.5rem;
            border-bottom: 1px solid #e0e0e0;
        }
        .form-header-product .title-group {
            flex-grow: 1;
        }
        .form-header-product h2 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            display: inline-block;
        }
        .form-header-product h2 input {
            font-size: 2rem;
            font-weight: 700;
            border: none;
            padding: 0;
            width: 100%;
        }
        .form-header-product h2 input:focus { outline: none; box-shadow: 0 2px 0 0 #6a1b9a; }
        .form-header-product .fav-icon {
            font-size: 1.5rem;
            color: #adb5bd;
            cursor: pointer;
            margin-left: 0.5rem;
        }
        .form-header-product .fav-icon:hover { color: #ffc107; }

        .image-placeholder {
            width: 200px;
            height: 200px;
            border: 2px dashed #ccc;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #999;
            background-color: #f8f9fa;
        }
        .image-placeholder i { font-size: 3rem; }

        .form-grid-2-col {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 kolom sama besar */
            gap: 2rem;
        }
        .form-group label, .form-group strong {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }
        .radio-group label {
            display: inline-block;
            margin-right: 1.5rem;
            font-weight: 500;
        }
        .checkbox-group label {
            display: inline-block;
            font-weight: 500;
            margin-left: 0.5rem;
        }
        
        .internal-notes {
            margin-top: 2rem;
        }
        .internal-notes h4 {
            font-size: 0.8rem;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        /* Dropdown Kustom */
        .custom-dropdown-wrapper {
            position: relative;
        }
        .custom-dropdown-input {
            cursor: pointer;
        }
        .custom-dropdown-menu {
            display: none; /* Sembunyi by default */
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 10;
            max-height: 200px;
            overflow-y: auto;
            margin-top: 4px;
        }
        .custom-dropdown-menu.show {
            display: block;
        }
        .custom-dropdown-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
        }
        .custom-dropdown-item:hover {
            background-color: #f4f4f5;
        }
        .dropdown-search-more {
            padding: 0.75rem 1rem;
            border-top: 1px solid #e0e0e0;
            font-size: 0.9rem;
        }
        .dropdown-search-more a {
            color: #0d6efd;
            text-decoration: none;
        }

        /* ============ CSS BARU UNTUK MODAL "SEARCH MORE" ============ */
        
        /* ... di dalam stok.blade.php ... */



        .modal-overlay {

            display: none; /* Sembunyi secara default */

            position: fixed;

            top: 0;

            left: 0;

            width: 100%;

            height: 100%;

            background-color: rgba(0, 0, 0, 0.6);

            z-index: 100;

            align-items: center;

            justify-content: center;

        }
        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 600px; /* Lebar modal */
            display: flex;
            flex-direction: column;
            max-height: 80vh; /* Tinggi maksimum */
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e0e0e0;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        .modal-close-btn {
            font-size: 1.5rem;
            font-weight: 600;
            color: #6c757d;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }

        .modal-body {
            padding: 1.5rem;
            overflow-y: auto; /* Scroll jika konten terlalu tinggi */
        }
        .modal-subheader {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .modal-subheader .search-bar input {
            padding: 0.6rem 1rem 0.6rem 2.5rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 250px;
        }
        .modal-subheader .pagination {
            font-size: 0.9rem;
            color: #555;
        }
        
        /* Kontainer untuk daftar/tabel di modal */
        .modal-list-container {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            overflow-x: auto; /* Ini akan memunculkan scrollbar horizontal jika perlu */
        }
        .modal-list-container table {
            width: 100%;
            border-collapse: collapse;
        }
        .modal-list-container th,
        .modal-list-container td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }
        .modal-list-container th {
            background-color: #f8f9fa;
        }
        .modal-list-container tr:last-child td {
            border-bottom: none;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e0e0e0;
            background-color: #f8f9fa;
        }

        /* ============ CSS BARU UNTUK MODAL BERTUMPUK ============ */
        
        /* Overlay untuk modal kedua, z-index lebih tinggi */
        .modal-overlay-stacked {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Latar belakang lebih tipis agar modal pertama terlihat redup */
            background-color: rgba(0, 0, 0, 0.3); 
            z-index: 200; /* Lebih tinggi dari modal pertama (100) */
            
            align-items: center;
            justify-content: center;
        }
        .modal-overlay-stacked.show {
            display: flex;
        }

        /* Konten untuk modal kedua, lebih kecil */
        .modal-content-stacked {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px; /* Lebih kecil dari modal pertama */
            display: flex;
            flex-direction: column;
            z-index: 201;
        }
        
        /* Body modal kedua, kita gunakan flex untuk menata form */
        .modal-body-stacked {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem; /* Jarak antar field */
        }

        /* ============ CSS BARU UNTUK SUB-NAVIGASI PRODUK ============ */
        
        /* Mengatur bilah aksi kiri agar bisa menampung menu baru */
        .action-bar-left {
            align-items: center;
        }

        .sub-nav-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1.5rem; /* Jarak dari judul 'Produk' */
            height: 100%;
        }

        .sub-nav-link {
            text-decoration: none;
            color: #555;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 0.75rem;
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap; /* Mencegah teks terpotong */
        }

        .sub-nav-link:hover {
            background-color: #f4f4f5;
            border-bottom-color: #ddd;
        }

        .sub-nav-link.active {
            color: #6a1b9a; /* Warna ungu utama */
            border-bottom-color: #6a1b9a;
        }

        /* ============ CSS BARU UNTUK FORM BOM (KOMPONEN) ============ */
        .component-table-container {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 1.5rem;
        }
        .component-table {
            width: 100%;
            border-collapse: collapse;
        }
        .component-table th, .component-table td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }
        .component-table th {
            background-color: #f8f9fa;
            font-size: 0.9rem;
        }
        .component-table-actions {
            padding: 1rem;
            background-color: #f8f9fa;
            border-top: 1px solid #e0e0e0;
        }
        .component-table-actions a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            margin-right: 1.5rem;
        }
        .component-table-actions a:hover { text-decoration: underline; }
        
        .empty-components-row td {
            text-align: center;
            color: #777;
            padding: 2rem;
            font-size: 0.95rem;
        }

        /* Responsif untuk HP (1 kolom) */
        @media (max-width: 900px) {
            .kanban-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .kanban-grid {
                grid-template-columns: 1fr;
            }
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem 1.25rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.9rem;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        td { color: #555; }
        tr:last-child td { border-bottom: none; }
        
        /* Label Status (Sesuai permintaan) */
        .status-label {
            padding: 0.3rem 0.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: capitalize;
        }
        .status-selesai { background-color: #d1fae5; color: #065f46; } /* Hijau */
        .status-draft { background-color: #e5e7eb; color: #374151; } /* Abu-abu */
        .status-dibatalkan { background-color: #fee2e2; color: #991b1b; } /* Merah */
        .status-siap { background-color: #dbeafe; color: #1e40af; } /* Biru */
        
        /* Styling Tanggal (Sesuai permintaan) */
        .date-due-past { color: #dc3545; font-weight: 500; } /* Merah */
        .date-due-today { color: #ffc107; font-weight: 500; } /* Emas */
        .date-due-future { color: #212529; } /* Hitam */

    </style>
</head>
<body>

    <div class="page-container">

        <header class="main-header">
            <div class="header-left">
                <div class="header-title">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Stok Persediaan</span>
                </div>
                <nav class="header-nav">
                    <a href="{{ route('stok.overview') }}" class="{{ request()->routeIs('stok.overview') ? 'active' : '' }}">Overview</a>
                    <div class="nav-item-dropdown">
                        <a href="#" id="operasiDropdownToggle" 
                           class="{{ request()->routeIs('stok.penerimaan') ? 'active-dropdown' : '' }}">
                           Operasi
                        </a>
                        <div id="operasiDropdownMenu" class="dropdown-menu">
                            <h3 class="dropdown-header">Transfer</h3>
                            <a href="{{ route('stok.penerimaan') }}" class="dropdown-item">Penerimaan</a>
                            <a href="#" class="dropdown-item">Pengiriman</a>
                            <h3 class="dropdown-header">Penyesuaian</h3>
                            <a href="#" class="dropdown-item">Inventaris Fisik</a>
                            <a href="#" class="dropdown-item">Pembuangan</a>
                            <h3 class="dropdown-header">Pengadaan</h3>
                            <a href="#" class="dropdown-item">Replenishment</a>
                        </div>
                    </div>
                    {{-- Ganti 'stok.produk' menjadi 'stok.produk.index' --}}
<a href="{{ route('stok.produk.index') }}" 
   class="{{ request()->routeIs('stok.produk.*') ? 'active' : '' }}">
   Produk
</a>
                    <a href="#">Laporan</a>
                    <a href="#">Konfigurasi</a>
                </nav>
            </div>
            <div class="header-right">
                <a href="#" class="nav-icon" aria-label="Notifikasi Pesan"><i class="fa-solid fa-comment-dots"></i></a>
                <a href="#" class="nav-icon" aria-label="Notifikasi Update"><i class="fa-solid fa-bell"></i></a>
                <a href="#" class="nav-icon" aria-label="Profil Pengguna"><i class="fa-solid fa-user-circle"></i></a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-button" aria-label="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
                </form>
            </div>
        </header>

        <main class="main-content">
            @yield('content')
        </main>

        <footer class="copyright">
            Copyright © 2025 Nuel. All rights reserved.
        </footer>

    </div>

    <script>
        // Script Dropdown Operasi
        const toggleButton = document.getElementById('operasiDropdownToggle');
        const dropdownMenu = document.getElementById('operasiDropdownMenu');
        if (toggleButton) {
            toggleButton.addEventListener('click', function (event) {
                event.preventDefault();
                dropdownMenu.classList.toggle('show');
                toggleButton.classList.toggle('active-dropdown');
            });
        }
        window.addEventListener('click', function (event) {
            if (toggleButton && !toggleButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                dropdownMenu.classList.remove('show');
                // Kita tidak hapus 'active-dropdown' agar tetap tersorot jika di halaman itu
                // toggleButton.classList.remove('active-dropdown'); 
            }
        });
    </script>

    @stack('scripts')

</body>
</html>