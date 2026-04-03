<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Maw Maw Donut</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #fff;
        }

        /* --- NAVBAR --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background-color: #FFFEFA; /* Putih krem seperti kartu login */
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-section img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid #F27575;
        }

        .logo-text h1 {
            font-size: 18px;
            color: #F27575; /* Samakan dengan warna tema */
            font-weight: bold;
        }

        .logo-text p {
            font-size: 11px;
            color: #666;
            margin-top: -3px;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #444;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #F27575;
        }

        .btn-wa {
            background-color: #F27575; /* Warna merah tema login */
            color: white !important;
            padding: 10px 22px;
            border-radius: 20px;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-wa:hover {
            background-color: #e06464;
            box-shadow: 0 4px 12px rgba(242, 117, 117, 0.3);
        }

        /* --- HERO SECTION --- */
        .hero {
            display: flex;
            height: calc(100vh - 75px);
            align-items: stretch;
        }

        .hero-left {
            flex: 1;
            background: linear-gradient(135deg, #F27575, #FFC6C9); /* Gradient merah ke pink */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 8%;
            color: white;
        }

        .hero-left h2 {
            font-size: 52px;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .hero-left h2 span {
            color: #FFFEFA;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .hero-left p {
            font-size: 18px;
            margin-bottom: 35px;
            opacity: 0.9;
            max-width: 450px;
            line-height: 1.6;
        }

        .hero-right {
            flex: 1;
            background: url('{{ asset("images/poto1beranda.jpg") }}') no-repeat center center;
            background-size: cover;
            position: relative;
        }

        /* Container Utama */
.produk-section {
    position: relative; /* Wajib ada untuk overlay */
    padding: 80px 0;    /* Jarak atas bawah */
    width: 100%;
    
    /* 1. Pasang Gambar Background Asli */
    background-image: url('{{ asset("images/pattern_donat.jpg") }}'); 
    background-repeat: repeat;
    background-size: 300px; /* Sesuaikan ukuran pola */
}

/* 2. Buat Lapisan Overlay di Atas Gambar */
.produk-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    
    /* Ganti warna overlay di sini agar kontras */
    background-color: rgba(255, 255, 255, 0.60); /* Putih transparan (85% opasitas) */
    /* ATAU gunakan krem jika ingin lebih warm: rgba(248, 241, 231, 0.9) */
    
    z-index: 1; /* Di atas gambar background */
}

/* 3. Pastikan Konten (Judul & Kartu) Tetap di Depan Overlay */
.produk-section {
    /* 1. Kembalikan Background */
    background-image: url('{{ asset("images/pattern_donat.jpg") }}');
    background-repeat: repeat;
    background-size: 300px; /* Atur ukuran pola donatnya di sini */
    
    /* 2. Jarak agar tulisan agak ke atas */
    padding-top: 20px; 
    padding-bottom: 50px;
    width: 100%;
    
    /* 3. Pastikan konten di dalamnya ke tengah */
    text-align: center;
}

/* Pastikan h2 (Produk Favorit) tidak punya margin bawaan yang bikin turun */
h2 {
    margin-top: 0;
    margin-bottom: 30px;
    font-weight: bold;
    color: #fcfcfc; /* Tambahkan baris ini */
}
.produk-grid {
    position: relative;
    z-index: 2; /* Di atas overlay */
}

/* Container pembungkus kartu */
.produk-grid {
    display: flex;             /* Mengaktifkan baris ke samping */
    flex-direction: row;       /* Memastikan arah horizontal */
    justify-content: center;   /* Menaruh kartu di tengah layar */
    gap: 20px;                /* Jarak antar kartu */
    padding: 40px 2%;
    flex-wrap: nowrap;         /* PAKSA agar tidak turun ke bawah */
    width: 100%;
    box-sizing: border-box;
}

/* Pengaturan Kartu */
.card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    
    /* Lebar kartu diatur agar muat 3 di layar standar */
    width: 320px;             
    flex-shrink: 0;            /* Mencegah kartu menciut jika layar sempit */
}

/* Pengaturan Gambar agar besar seperti permintaanmu */
.card img {
    width: 100%;
    height: 300px;             /* Tinggi gambar */
    object-fit: cover;         /* Gambar tidak gepeng */
    display: block;
}

/* Label Pink di bawah teks */
.card-label {
    background-color: #F27575; /* Pink merah tema MawMaw */
    color: white;
    padding: 15px 0;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 15px;
    text-align: center;
    width: 100%;
    margin: 0;
}

        .heart-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            background: white;
            color: #F27575;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* --- FOOTER --- */
        footer {
            background-color: #1a1a1a;
            color: #999;
            padding: 80px 8% 40px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .footer-col h4 {
            color: white;
            font-size: 20px;
            margin-bottom: 25px;
        }

        .footer-col p, .footer-col a {
            color: #bbb;
            font-size: 14px;
            margin-bottom: 12px;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-col a:hover {
            color: #F27575;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons img {
            width: 24px;
            filter: invert(1) opacity(0.7);
        }

        @media (max-width: 768px) {
            .hero { flex-direction: column; height: auto; }
            .hero-left { padding: 80px 8%; }
            .hero-right { height: 300px; }
            .nav-links { display: none; }
        }
        .footer-links ul {
    list-style: none; /* Menghilangkan titik list */
    padding: 0;
    margin: 0;
}
/* Mengganti warna judul "Link Cepat" saja */
.footer-links h3 {
    color: #fefdfd; /* Ganti dengan warna pink tema kamu */
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
}

.footer-links li {
    margin-bottom: 10px; /* Memberikan jarak antar tulisan ke bawah */
}

.footer-links a {
    text-decoration: none;
    color: #cccccc; /* Sesuaikan warna abu-abu seperti di gambar */
    font-size: 16px;
    transition: 0.3s;
}

.footer-links a:hover {
    color: #F27575; /* Warna berubah saat kursor di atasnya */
}
    </style>
</head>
<body>

    <nav>
        <div class="logo-section">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
            <div class="logo-text">
                <h1>Maw Maw Donut</h1>
                <p>Maw-nya keterusan</p>
            </div>
        </div>
        <div class="nav-links">
            <a href="#">Beranda</a>
            <a href="#">Tentang Kami</a>
            <a href="#">Katalog Produk</a>
            <a href="#" class="btn-wa">Chat Via WhatsApp</a>
            <i class="fa-solid fa-magnifying-glass" style="color: #F27575; cursor: pointer;"></i>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-left">
            <h2>Selamat Datang Di <br> <span>Maw Maw Donut</span></h2>
            <p>Brand lokal yang menyajikan kebahagiaan lewat donat lembut dengan beragam topping kekinian.</p>
            <a href="#" class="btn-wa" style="width: fit-content; padding: 18px 40px; font-size: 16px;">Chat Via WhatsApp</a>
        </div>
        <div class="hero-right"></div>
    </div>

    <section class="produk-section">
        <h2 style="text-align: center; margin-top: 0px; margin-bottom: 10px; position: relative; z-index: 2; color: #000000;">Produk Favorit</h2>

        <div class="produk-grid">
    <div class="card">
        <img src="{{ asset('images/babydonat.jpg') }}" alt="Baby Donat">
        <div class="card-label">Baby Donat</div>
    </div>

    <div class="card">
        <img src="{{ asset('images/donatjadul.jpg') }}" alt="Donat Jadul">
        <div class="card-label">Donat Jadul</div>
    </div>

    <div class="card">
        <img src="{{ asset('images/donattoping.jpg') }}" alt="Donat Topping">
        <div class="card-label">Donat Topping</div>
    </div>
</div>
    </section>

    <footer>
        <div class="footer-col">
            <h4>Kontak Kami</h4>
            <p><i class="fa-solid fa-location-dot"></i> Cabang Pusat Maw Maw Donut</p>
            <p><i class="fa-brands fa-whatsapp"></i> 081528844756</p>
            <p><i class="fa-solid fa-envelope"></i> Mawmawdonut.Btg@Gmail.Com</p>
            <br>
            <p>Jam Operasional: 08.00 - 22.00 WIB</p>
        </div>

        <div class="footer-links">
    <h3>Link Cepat</h3>
    <ul>
        <li><a href="/beranda">Beranda</a></li>
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#">Katalog Produk</a></li>
        <li><a href="#">Kategori</a></li>
    </ul>
</div>

        <div class="footer-col">
            <h4>Ikuti Kami</h4>
            <div class="social-icons">
                <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" alt="Instagram"></a>
                <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/124/124010.png" alt="Facebook"></a>
            </div>
        </div>
        

    </footer>

</body>
</html>