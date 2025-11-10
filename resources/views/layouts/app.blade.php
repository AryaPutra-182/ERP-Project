<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP - @yield('title')</title>

    <style>
        /* Global & Body */
        html, body {
            height: 100%; 
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #1a1a1a; 
            color: #ecf0f1;
            overflow: hidden; 
        }

        /* Header Styling (YANG HILANG) */
        .header {
            background-color: #262626; 
            color: #00A9B5;
            padding: 15px 40px;
            font-size: 1.8em;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.5);
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px; /* Tinggi header tetap */
            box-sizing: border-box; /* Agar padding tidak menambah tinggi */
        }
        .user-profile {
            color: #ecf0f1;
            font-size: 0.8em;
            display: flex;
            align-items: center;
        }
        .user-profile img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
        }

        /* Container utama (YANG HILANG) */
        .wrapper {
            display: flex;
            height: calc(100vh - 70px); /* 100% tinggi layar dikurangi tinggi header */
        }

        /* Sidebar Styling (YANG HILANG) */
        .sidebar {
            width: 250px; 
            background-color: #262626; 
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.5); 
            flex-shrink: 0;
            overflow-y: auto; 
            box-sizing: border-box;
        }
        .sidebar-header {
            color: #00A9B5;
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul li {
            margin-bottom: 10px;
        }
        .sidebar ul li a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 8px; 
            transition: background-color 0.3s ease;
            font-size: 1.1em;
            display: flex;
            align-items: center;
        }
        .sidebar ul li a:hover {
            background-color: #00A9B5; 
            color: white;
        }
        .sidebar ul li a.active {
            background-color: #00A9B5;
            color: white;
            font-weight: bold;
        }
        .sidebar ul li strong {
            display: block;
            color: #95a5a6;
            padding: 10px 15px 5px;
            font-size: 0.9em;
            text-transform: uppercase;
        }
        .sidebar ul li ul {
            margin-top: 5px;
        }
        .sidebar ul li ul li a {
            padding-left: 30px; 
            font-size: 1em;
        }

        /* Main Content Area */
        .main-content {
            flex-grow: 1;
            padding: 40px; 
            overflow-y: auto; 
        }
        h1 {
            color: #00A9B5; 
            margin-bottom: 30px;
            font-size: 2.2em;
            border-bottom: 2px solid #34495e;
            padding-bottom: 15px;
        }
        
        /* Layout Form 2 Kolom (YANG SUDAH BERHASIL) */
        .form-layout {
            display: grid;
            grid-template-columns: 2fr 1fr; 
            gap: 40px;
        }
        .form-column-left {
            grid-column: 1;
            display: flex;
            flex-direction: column;
            gap: 25px; 
        }
        .form-column-right {
            grid-column: 2;
            display: flex;
            flex-direction: column;
            gap: 25px; 
        }

        /* Form Group */
        .form-group {
            margin-bottom: 0; 
        } 
        label { 
            display: block; 
            margin-bottom: 10px; 
            font-weight: bold;
            color: #00A9B5; /* Warna label teal */
            font-size: 1.1em;
        }

        /* Input Fields (BULAT) */
        input[type="text"], 
        input[type="number"], 
        select, 
        textarea { 
            width: 100%; 
            padding: 12px 20px; 
            box-sizing: border-box;
            background-color: #34495e; 
            border: 1px solid #7f8c8d;
            border-radius: 25px; /* SANGAT BULAT */
            color: #ecf0f1;
            font-size: 1.1em;
        }
        textarea {
            border-radius: 15px; 
            height: 250px; 
            resize: vertical; 
        }

        /* Checkbox Group */
        .checkbox-group {
            display: flex; 
            gap: 25px; 
            padding: 10px 0;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 1em;
            font-weight: normal;
            color: #ecf0f1; 
            margin-bottom: 0;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 8px;
            width: auto; 
        }

        /* Image Upload */
        .image-upload-area {
            width: 100%; 
        }
        .image-upload-preview {
            width: 100%;
            height: 150px; 
            background-color: #34495e;
            border: 1px dashed #7f8c8d;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-top: 10px;
            cursor: pointer;
        }
        .image-upload-preview img {
            max-width: 100%;
            max-height: 100%;
            display: block;
            object-fit: cover;
        }
        .image-upload-preview .placeholder-icon {
            color: #7f8c8d;
            font-size: 3em;
        }

        /* Submit Button (di bawah) */
        .submit-button-container {
            padding-top: 20px;
            margin-top: 30px;
            display: flex;
            justify-content: flex-start; 
        }
        button[type="submit"] {
            background-color: #00A9B5;
            color: white;
            font-weight: bold;
            padding: 14px 25px;
            border: none;
            border-radius: 25px; 
            cursor: pointer;
            font-size: 1.2em;
            transition: background-color 0.3s ease;
        }
        button[type="submit"]:hover {
            background-color: #007D85;
        }

        /* Alerts & Errors */
        .alert-success { 
            padding: 15px; 
            background-color: #27ae60; 
            color: white; 
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .text-danger { 
            color: #e74c3c; 
            font-size: 0.95em; 
            margin-top: 5px;
        }
        table {
        width: 100%;
        border-collapse: collapse; /* Garis tabel jadi satu */
        margin-top: 20px;
        background-color: #2c3e50; /* Latar tabel gelap */
    }
    table thead {
        background-color: #34495e; /* Header tabel */
    }
    table th, table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #4a627a;
    }
    table th {
        color: #00A9B5; /* Header teal */
        font-size: 1.1em;
    }
    table tbody tr:hover {
        background-color: #34495e; /* Efek hover */
    }
    .table-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }

    /* Badge untuk Tipe */
    .badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.9em;
        font-weight: bold;
    }
    .badge-product {
        background-color: #2980b9; /* Biru */
        color: white;
    }
    .badge-material {
        background-color: #f39c12; /* Kuning */
        color: #333;
    }

    /* Tombol Aksi */
    .button-tambah {
        background-color: #00A9B5;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        margin-right: 10px;
    }
    .button-edit {
        background-color: #2ecc71; /* Hijau */
        color: white;
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 0.9em;
    }
    .button-delete {
        background-color: #e74c3c; /* Merah */
        color: white;
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 0.9em;
    }
    .product-grid {
        display: grid;
        /* Buat 4 kolom, atau sesuaikan angkanya */
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); 
        gap: 25px;
        margin-top: 20px;
    }
    .product-card {
        background-color: #2c3e50;
        border-radius: 8px;
        overflow: hidden;
        text-decoration: none; /* Hilangkan garis bawah link */
        color: #ecf0f1;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.4);
    }
    .card-image-container {
        width: 100%;
        height: 180px; /* Tinggi gambar tetap */
        background-color: #34495e;
        position: relative;
    }
    .card-image {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Agar gambar pas */
    }
    .card-badge {
        position: absolute;
        top: 10px;
        right: 10px;
    }
    .card-content {
        padding: 15px;
    }
    .card-content h4 {
        margin: 0;
        font-size: 1.1em;
        /* Potong teks jika terlalu panjang */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis; 
    }


    .button-kembali {
        display: inline-block;
        background-color: #34495e;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        margin-bottom: 20px;
    }
    .detail-layout {
        display: grid;
        grid-template-columns: 1fr 1fr; /* 2 kolom sama besar */
        gap: 40px;
    }
    .detail-kiri, .detail-kanan {
        background-color: #2c3e50;
        padding: 25px;
        border-radius: 8px;
    }
    .detail-image {
        width: 100%;
        border-radius: 8px;
        background-color: #34495e;
    }
    .detail-info {
        font-size: 1.1em;
        margin-top: 15px;
        border-bottom: 1px solid #34495e;
        padding-bottom: 10px;
    }
    .detail-info strong {
        color: #00A9B5;
        min-width: 100px;
        display: inline-block;
    }
    .info-box {
        background-color: #34495e;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
    }
    .info-box label {
        display: block;
        color: #95a5a6;
        font-size: 0.9em;
        margin-bottom: 5px;
    }
    .info-box span {
        font-size: 1.8em;
        font-weight: bold;
        color: #ecf0f1;
    }
    .catatan-box {
        background-color: #34495e;
        border-radius: 8px;
        padding: 20px;
        min-height: 150px;
        line-height: 1.6;
    }
    .action-buttons {
        display: flex;
        gap: 15px; /* Sedikit jarak tambahan */
        margin-bottom: 20px;
        margin-top: 10px; /* Jarak dari info box */
    }

    /* Tombol Edit (Hijau) */
    .button-edit {
        background-color: #27ae60; /* Hijau flat */
        color: white;
        font-weight: bold;
        padding: 14px 25px;
        border: none;
        border-radius: 25px; /* Bulat */
        cursor: pointer;
        font-size: 1.1em;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }
    .button-edit:hover {
        background-color: #2ecc71;
    }

    /* Tombol Hapus (Teal - Sesuai Mockup) */
    .button-delete {
        background-color: #00A9B5; /* Teal (Sama seperti Submit) */
        color: white;
        font-weight: bold;
        padding: 14px 25px;
        border: none;
        border-radius: 25px; /* Bulat */
        cursor: pointer;
        font-size: 1.1em;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Samakan font */
        transition: background-color 0.3s ease;
    }
    .button-delete:hover {
        background-color: #007D85;
    }
        
    /* ==========================
    == CSS BARU UNTUK FORM PARTNER ==
    ============================= */

    /* Kotak Section (Informasi Utama, dll) */
    .form-section {
        background-color: #2c3e50; /* Latar biru gelap */
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 30px;
    }
    .form-section-header {
        color: #ecf0f1; /* Teks putih */
        font-size: 1.5em;
        font-weight: bold;
        border-bottom: 1px solid #34495e;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    /* Layout 2 Kolom di dalam Kotak */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr; /* 2 Kolom sama besar */
        gap: 25px;
    }
    .form-col {
        /* Tidak perlu style khusus, .form-group akan mengisinya */
    }

    /* Ubah input agar lebih kotak (sesuai mockup) */
    input[type="text"], 
    input[type="number"], 
    select, 
    textarea,
    .form-input-file /* Terapkan juga ke file input */
    { 
        border-radius: 8px; /* Sudut lebih kotak */
    }

    /* Tombol di Bawah Form */
    .form-footer-buttons {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    .button-secondary { /* Untuk tombol "Reset Form" */
        background-color: #7f8c8d;
        color: white;
        font-weight: bold;
        padding: 14px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.1em;
    }
    .button-secondary:hover {
        background-color: #95a5a6;
    }
    /* Layout untuk tombol di atas H1 */
    .action-buttons-header {
        display: flex;
        justify-content: space-between; /* Tombol Kembali di kiri, Aksi di kanan */
        align-items: center;
        margin-bottom: 20px;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
    }

    /* Styling untuk info read-only */
    .form-group-readonly {
        margin-bottom: 20px;
    }
    .form-group-readonly label {
        color: #00A9B5; /* Label Teal */
        font-size: 1em;
        margin-bottom: 5px;
    }
    .form-group-readonly p {
        font-size: 1.1em;
        color: #ecf0f1;
        margin: 0;
        padding-left: 10px;
    }

    .action-buttons-group {
        display: flex;
        flex-wrap: wrap; /* Agar rapi di HP */
        gap: 15px;
        margin-bottom: 20px;
    }

    /* Styling tombol aksi individu */
    .button-action-status, 
    .button-action-confirm, 
    .button-action-receive, 
    .button-action-cancel,
    .button-print {
        border: none;
        border-radius: 20px; /* Sangat bulat */
        padding: 10px 20px;
        font-size: 1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    /* Warna spesifik tombol */
    .button-action-status { background-color: #34495e; color: #ecf0f1; }
    .button-action-confirm { background-color: #00A9B5; color: white; }
    .button-action-receive { background-color: #27ae60; color: white; }
    .button-action-cancel { background-color: #e74c3c; color: white; }
    .button-print { background-color: #8e44ad; color: white; } /* Tombol Print Ungu */

    /* Styling tabel item PO */
    .po-item-list {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .po-item-list th, .po-item-list td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #34495e;
    }
    .po-item-list th {
        color: #95a5a6;
        text-transform: uppercase;
        font-size: 0.9em;
    }
    .po-item-list td {
        font-size: 1.1em;
    }

    /* Styling Grand Total */
    .po-item-list tfoot td {
        font-size: 1.3em;
        font-weight: bold;
        color: #00A9B5;
        text-align: right;
        border-top: 2px solid #00A9B5;
        padding-top: 15px;
    }
    .po-item-list tfoot td:first-child {
        color: #ecf0f1;
        text-align: left;
    }

    /* ==========================
    == CSS KHUSUS PRINT (PENTING) ==
    ============================= */
    @media print {
        /* Sembunyikan semua yang BUKAN konten */
        body > .header, 
        body > .wrapper > .sidebar,
        .action-buttons-header,
        .action-buttons-group,
        h1 {
            display: none !important;
        }

        /* Pastikan konten utama mengisi halaman */
        html, body {
            background-color: white !important;
            color: black !important;
            overflow: visible !important;
        }
        body > .wrapper, .main-content {
            width: 100% !important;
            height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
        }

        /* Atur ulang style untuk print */
        .form-section {
            background-color: white !important;
            color: black !important;
            border: 1px solid #ccc;
            box-shadow: none !important;
            padding: 15px;
            page-break-inside: avoid; /* Jangan potong section di tengah halaman */
        }
        .form-section-header, label, h1, h2 {
            color: #333 !important;
        }
        .po-item-list th, .po-item-list td {
            color: black !important;
            border-bottom: 1px solid #ccc;
        }
        .po-item-list tfoot td {
             color: black !important;
             border-top: 2px solid black;
        }
        .form-group-readonly p {
            color: black !important;
        }
        
    } 
    
    /* Ubah input 'date' agar rapi */
    input[type="date"].form-input-file {
        border-radius: 8px; /* Samakan dengan input file */
        padding: 10px 18px; /* Atur padding */
    }

    /* Header tabel item (Product, Desc, Qty...) */
    .item-table-header {
        display: grid;
        grid-template-columns: 3fr 3fr 1fr 1fr 1fr 50px; /* 6 Kolom */
        gap: 15px;
        font-weight: bold;
        color: #95a5a6;
        text-transform: uppercase;
        font-size: 0.9em;
        padding: 0 10px 10px 10px;
        border-bottom: 1px solid #34495e;
        margin-bottom: 10px;
    }

    /* Baris item (dinamis) */
    .item-table-row {
        display: grid;
        grid-template-columns: 3fr 3fr 1fr 1fr 1fr 50px; /* 6 Kolom */
        gap: 15px;
        margin-bottom: 10px;
        align-items: center;
    }

    /* Ini triknya: buat input terlihat seperti teks biasa */
    .item-table-row input[type="text"],
    .item-table-row input[type="number"],
    .item-table-row select {
        background-color: transparent; /* Transparan */
        border: none; /* Tanpa border */
        border-radius: 0;
        padding: 10px;
        color: #ecf0f1;
        font-size: 1.1em;
        width: 100%;
    }
    .item-table-row input:focus,
    .item-table-row select:focus {
         background-color: #34495e; /* Beri latar saat diklik */
         border-radius: 8px;
    }

    /* Tombol hapus baris */
    .button-delete-item {
        background-color: #e74c3c;
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-weight: bold;
        font-size: 1.2em;
        cursor: pointer;
        margin: 0 auto;
    }

    /* Grand Total */
    .grand-total-row {
        display: flex;
        justify-content: flex-end; /* Rata kanan */
        margin-top: 20px;
        padding-top: 15px;
        border-top: 2px solid #34495e;
        align-items: center;
    }
    .grand-total-label {
        font-size: 1.2em;
        font-weight: bold;
        color: #ecf0f1;
        margin-right: 20px;
    }
    .grand-total-value {
        font-size: 1.5em;
        font-weight: bold;
        color: #00A9B5;
        min-width: 150px;
        text-align: right;
    }

    .action-buttons-group {
        display: flex;
        flex-wrap: wrap; /* Agar rapi di HP */
        gap: 15px;
        margin-bottom: 20px;
    }

    /* Styling tombol aksi individu */
    .button-action-status, 
    .button-action-confirm, 
    .button-action-receive, 
    .button-action-cancel,
    .button-print {
        border: none;
        border-radius: 20px; /* Sangat bulat */
        padding: 10px 20px;
        font-size: 1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    /* Warna spesifik tombol */
    .button-action-status { background-color: #34495e; color: #ecf0f1; }
    .button-action-confirm { background-color: #00A9B5; color: white; }
    .button-action-receive { background-color: #27ae60; color: white; }
    .button-action-cancel { background-color: #e74c3c; color: white; }
    .button-print { background-color: #8e44ad; color: white; } /* Tombol Print Ungu */

    /* Styling tabel item PO */
    .po-item-list {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .po-item-list th, .po-item-list td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #34495e;
    }
    .po-item-list th {
        color: #95a5a6;
        text-transform: uppercase;
        font-size: 0.9em;
    }
    .po-item-list td {
        font-size: 1.1em;
    }
    /* Atur rata kanan untuk angka */
    .po-item-list th:nth-child(3), .po-item-list td:nth-child(3), /* Qty */
    .po-item-list th:nth-child(4), .po-item-list td:nth-child(4), /* Unit Price */
    .po-item-list th:nth-child(5), .po-item-list td:nth-child(5)  /* Subtotal */
    {
        text-align: right;
    }

    /* Styling Grand Total */
    .po-item-list tfoot td {
        font-size: 1.3em;
        font-weight: bold;
        color: #00A9B5;
        text-align: right;
        border-top: 2px solid #00A9B5;
        padding-top: 15px;
    }
    .po-item-list tfoot td:first-child {
        color: #ecf0f1;
        text-align: left;
    }

    /* ==========================
    == CSS KHUSUS PRINT (PENTING) ==
    ============================= */
    @media print {
        /* Sembunyikan semua yang BUKAN konten */
        body > .header, 
        body > .wrapper > .sidebar,
        .action-buttons-header,
        .action-buttons-group,
        h1 {
            display: none !important;
        }

        /* Pastikan konten utama mengisi halaman */
        html, body {
            background-color: white !important;
            color: black !important;
            overflow: visible !important;
        }
        body > .wrapper, .main-content {
            width: 100% !important;
            height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
        }

        /* Atur ulang style untuk print */
        .form-section {
            background-color: white !important;
            color: black !important;
            border: 1px solid #ccc;
            box-shadow: none !important;
            padding: 15px;
            page-break-inside: avoid; /* Jangan potong section di tengah halaman */
        }
        .form-section-header, label, h1, h2,
        .po-item-list th, .po-item-list td {
            color: #333 !important;
        }
        .po-item-list th, .po-item-list td {
            border-bottom: 1px solid #ccc;
        }
        .po-item-list tfoot td {
             color: black !important;
             border-top: 2px solid black;
        }
        .form-group-readonly p {
            color: black !important;
        }
    }
    </style>
    @stack('styles') </head>
</head>

<script src="//unpkg.com/alpinejs" defer></script> </body>
</html>
<body>
    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts') </body>

    <div class="header">
        <div>ERP System</div>
        <div class="user-profile">
            <img src="https://i.pravatar.cc/30?img=68" alt="User">
            Profile
        </div>
    </div>

    <div class="wrapper">
        
        <div class="sidebar">
            <ul>
                <li><a href="/">Dashboard</a></li>
                <li>
                    <strong>Master Data</strong>
                    <ul>
    <li>
        <a href="{{ route('products.create', ['type' => 'product']) }}"
           class="{{ request()->routeIs('products.create') && request('type') == 'product' ? 'active' : '' }}">
           Buat Produk
        </a>
    </li>

    <li>
        <a href="{{ route('products.create', ['type' => 'material']) }}"
           class="{{ request()->routeIs('products.create') && request('type') == 'material' ? 'active' : '' }}">
           Buat Bahan
        </a>
    </li>

    <li>
        <a href="{{ route('products.index', ['type' => 'product']) }}"
           class="{{ request()->routeIs('products.index') && request('type') == 'product' ? 'active' : '' }}">
           Daftar Produk
        </a>
    </li>

    <li>
        <a href="{{ route('products.index', ['type' => 'material']) }}"
           class="{{ request()->routeIs('products.index') && request('type') == 'material' ? 'active' : '' }}">
           Daftar Bahan
        </a>
    </li>

   <strong>Master Data</strong>
<ul>
    <li><a href="{{ route('partners.create') }}" class="{{ request()->routeIs('partners.create') ? 'active' : '' }}">Buat Partner</a></li>
    <li><a href="{{ route('partners.index') }}" class="{{ request()->routeIs('partners.index') ? 'active' : '' }}">Daftar Partner</a></li>
</ul>
</ul>
<li>
    <strong>Purchasing</strong>
    <ul>
        <li><a href="{{ route('purchase_orders.create') }}" class="{{ request()->routeIs('purchase_orders.create') ? 'active' : '' }}">Buat RFQ</a></li>
        <li><a href="{{ route('purchase_orders.index') }}" class="{{ request()->routeIs('purchase_orders.index') ? 'active' : '' }}">Daftar RFQ</a></li>
    </ul>
</li>

                </li>
                <li>
                    <strong>Manufacturing</strong>
                    <ul>
                        <li><a href="#">Work Orders</a></li>
                        <li><a href="#">Bill of Materials</a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="main-content">
            @yield('content')
        </div>
    </div>

</body>
</html>