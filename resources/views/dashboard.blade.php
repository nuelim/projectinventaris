<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventaris Aset</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Reset CSS dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: 'Inter', sans-serif; /* Font modern yang bersih */
            line-height: 1.6;
        }

        /* Kontainer Utama dengan Gradasi Ungu Muda */
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Gradasi Ungu Muda seperti yang diminta */
            background: linear-gradient(135deg, #ede7f6 0%, #d1c4e9 100%);
        }

        /* ------------------------- */
        /* Navigasi Atas (Top Nav)   */
        /* ------------------------- */
        .top-nav {
            display: flex;
            justify-content: flex-end; /* Memposisikan item ke kanan */
            align-items: center;
            padding: 1.5rem 2.5rem;
            width: 100%;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.75rem; /* Jarak antar ikon */
        }

        .nav-icon {
            font-size: 1.5rem; /* Ukuran ikon di nav */
            color: #4a4a4a;
            cursor: pointer;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-icon:hover {
            color: #6a1b9a; /* Warna ungu lebih gelap saat disentuh */
        }

        /* Badge Notifikasi (Gelembung Obrolan) */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background-color: #d32f2f; /* Merah */
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        .profile-icon img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* ------------------------- */
        /* Konten Utama (Menu Grid)  */
        /* ------------------------- */
        .main-content {
            flex-grow: 1; /* Mengisi sisa ruang */
            display: flex;
            align-items: center; /* Vertikal ke tengah */
            justify-content: center; /* Horizontal ke tengah */
            padding: 2rem;
        }

        .menu-grid {
            display: grid;
            /* Membuat 4 kolom, Anda bisa ganti jadi repeat(4, 1fr) jika ingin 4x2 */
            grid-template-columns: repeat(4, 1fr); 
            gap: 2rem; /* Jarak antar kotak menu */
            max-width: 1000px;
            width: 100%;
        }

        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.85); /* Latar belakang putih semi-transparan */
            border-radius: 16px; /* Sudut melengkung modern */
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-decoration: none;
            color: #333;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(5px); /* Efek 'glassmorphism' */
        }

        .menu-item:hover {
            transform: translateY(-8px); /* Efek 'terangkat' saat disentuh */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .menu-item i {
            font-size: 3rem; /* Ikon besar */
            margin-bottom: 1rem;
            color: #6a1b9a; /* Warna ikon ungu */
        }

        .menu-item span {
            font-size: 1rem;
            font-weight: 600;
            color: #4a4a4a;
        }

        /* Responsif untuk layar kecil (HP) */
        @media (max-width: 768px) {
            .menu-grid {
                /* Ganti jadi 2 kolom di HP */
                grid-template-columns: repeat(2, 1fr);
            }
            .top-nav {
                padding: 1rem 1.5rem;
            }
            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">

        <nav class="top-nav">
            <div class="nav-right">
                <a href="#" class="nav-icon" aria-label="Notifikasi Pesan">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span class="notification-badge">3</span>
                </a>
                
                <a href="#" class="nav-icon" aria-label="Notifikasi Update">
                    <i class="fa-solid fa-bell"></i>
                </a>

                <a href="#" class="nav-icon profile-icon" aria-label="Profil Pengguna">
                    <i class="fa-solid fa-user-circle"></i>
                </a>

                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 1rem;">
                @csrf
                <button type="submit" class="nav-icon" aria-label="Logout" style="background: none; border: none; cursor: pointer; padding: 0; font-size: 1.4rem; color: #4a4a4a;">
                <i class="fa-solid fa-right-from-bracket"></i>
                </button>
                </form>
            </div>
        </nav>

        <main class="main-content">
            <div class="menu-grid">
                
                <a href="{{ route('stok.overview') }}" class="menu-item">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Stok Persediaan</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Kualitas</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span>Maintenance</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-barcode"></i>
                    <span>Barcode</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-truck-loading"></i>
                    <span>Aset Masuk</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>Aset Keluar</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Laporan</span>
                </a>

                <a href="#" class="menu-item">
                    <i class="fa-solid fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
            </div>
        </main>

    </div>

</body>
</html>