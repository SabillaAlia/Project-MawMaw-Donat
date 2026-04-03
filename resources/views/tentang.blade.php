<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Maw Maw Donut</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* --- NAVBAR (Disamakan dengan Beranda agar Konsisten) --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background-color: #FFFEFA; /* Menggunakan krem terang seperti Beranda */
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

        .logo-text h3 {
            font-size: 18px;
            color: #F27575;
            font-weight: bold;
            margin: 0;
        }

        .logo-text small {
            font-size: 11px;
            color: #666;
            display: block;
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
            background-color: #F27575;
            color: white !important;
            padding: 10px 22px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .search-icon {
            color: #F27575;
            cursor: pointer;
        }

        /* --- TENTANG KAMI: HERO --- */
        .tentang-hero {
    /* 1. UKURAN LEBIH LUAS (AGAK KEBAWAH) */
    height: 85vh; 
    width: 100%;
    
    /* 2. FOTO SINGLE (TIDAK DOUBLE/BANYAK) */
    background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), 
                url('{{ asset("images/bg_tentangkami.jpg") }}'); 
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    
    /* 3. SETTING UNTUK GRADASI */
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

/* 4. EFEK GRADASI PINK DI BAGIAN BAWAH FOTO */
.tentang-hero::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 300px; /* Tinggi area gradasi pink */
    /* Mengubah foto perlahan menjadi warna pink tema kamu */
    background: linear-gradient(to bottom, rgba(255, 192, 203, 0) 0%, #FFC0CB 100%);
    z-index: 1;
}

/* 5. TULISAN TENTANG KAMI */
.tentang-hero h1 {
    font-size: 72px;
    color: white;
    font-weight: bold;
    text-shadow: 2px 2px 15px rgba(0,0,0,0.5);
    position: relative;
    z-index: 2; /* Agar tulisan tidak tertutup gradasi */
}

        /* --- SLIDE 2: SEJARAH --- */
    .sejarah-section {
    padding: 100px 10%;
    /* Menambahkan overlay hitam transparan (rgba 0,0,0,0.1) di atas gambar */
    background-image: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), 
                      url('{{ asset("images/bg2.jpg") }}'); 
    
    background-repeat: no-repeat;
    background-size: 100% auto;
    background-position: top center;
    background-color: #fff; 
    
    text-align: center;
    position: relative;
    width: 100%;
}

.sejarah-container {
    max-width: 900px;
    margin: 0 auto;
    background-color: #ffffff; /* Putih solid */
    padding: 60px 50px;
    border-radius: 30px;
    
    /* Shadow dibuat lebih gelap (0.2) agar kontras dengan BG pink */
    box-shadow: 0 20px 60px rgba(0,0,0,0.2); 
    
    position: relative;
    z-index: 2;
}

        .sejarah-container h2 {
            font-size: 32px;
            color: #F27575;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sejarah-container p {
            font-size: 16px;
            color: #555;
            line-height: 1.8;
            margin-bottom: 20px;
            text-align: center;
        }

        /* --- GALERI --- */
        .galeri-grid {
    display: flex;
    gap: 20px;
    justify-content: center;
    padding: 40px 10%;
    background-color: transparent; /* Biarkan pattern tetap terlihat di sela-sela */
}

.galeri-item {
    flex: 1;
    height: 450px; /* Samakan tingginya */
    border-radius: 20px;
    overflow: hidden;
    border: 5px solid white;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.galeri-item img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Foto tidak akan gepeng */
}

        .galeri-item:hover img {
            transform: scale(1.1);
        }

        /* --- DIVIDER --- */
        .pattern-divider {
            height: 100px;
            background-image: url('{{ asset("images/interior1_jpg") }}');
            background-size: 250px;
            background-repeat: repeat-x;
            opacity: 0.3;
        }

        .outlet-header {
    text-align: center;
    margin-top: 50px;
    margin-bottom: 30px;
}

.outlet-title {
    font-size: 30px;
    color: #F27575; /* Warna pink tema Maw Maw */
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

/* Garis dekorasi di bawah tulisan */
.outlet-underline {
    width: 80px;
    height: 5px;
    background-color: #F27575;
    margin: 0 auto;
    border-radius: 5px;
}

/* Pastikan galeri-grid memiliki jarak yang pas */
.galeri-grid {
    display: flex;
    gap: 30px;
    justify-content: center;
    padding: 20px 10% 80px;
}

.footer-section {
    background-color: #1a1a1a; /* Warna hitam gelap */
    color: white;
    padding: 60px 10%;
    font-family: sans-serif;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 40px;
}

.footer-column {
    flex: 1;
    min-width: 200px;
}

.footer-column h3 {
    font-size: 20px;
    margin-bottom: 25px;
    font-weight: bold;
}

.footer-column ul {
    list-style: none;
    padding: 0;
}

.footer-column ul li {
    margin-bottom: 15px;
    color: #ccc; /* Warna teks abu-abu terang agar nyaman dibaca */
    font-size: 14px;
}

.footer-column ul li a {
    color: #ccc;
    text-decoration: none;
    transition: 0.3s;
}

.footer-column ul li a:hover {
    color: #F27575; /* Warna pink saat di-hover */
}

.jam-ops {
    margin-top: 20px;
    font-style: italic;
}

.social-icons {
    display: flex;
    gap: 15px;
}

.social-icons img {
    width: 30px; /* Ukuran icon sosmed */
    filter: invert(1); /* Jika icon berwarna hitam, ini akan mengubahnya jadi putih */
}

html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    /* Mengatur agar background body sama dengan footer jika konten sedikit */
    background-color: #1a1a1a; 
}

/* Memastikan konten utama punya tinggi minimal setinggi layar */
.main-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Jika footer ingin selalu di bawah meski konten sedikit */
.footer-section {
    margin-top: auto; 
}
    </style>
</head>
<body>

    <nav>
        <div class="logo-section">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
            <div class="logo-text">
                <h3>Maw Maw Donut</h3>
                <small>Maw-nya keterusan</small>
            </div>
        </div>
        <div class="nav-links">
            <a href="{{ url('/beranda') }}">Beranda</a>
            <a href="{{ url('/tentang-kami') }}">Tentang Kami</a>
            <a href="#">Katalog Produk</a>
            <a href="#" class="btn-wa">Chat Via WhatsApp</a>
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
        </div>
    </nav>

    <section class="tentang-hero">
        <h1>Tentang Kami</h1>
    </section>


    <section class="sejarah-section">
        <div class="sejarah-container">
            <h2>Sejarah Berdirinya Maw Maw Donut</h2>
            <p>
                Maw Maw Donut adalah brand lokal yang telah berdiri sejak 2015 dan hadir untuk menghadirkan donat 
                yang lezat serta berkualitas bagi para pecinta camilan manis. Kami menyediakan berbagai 
                varian donat dengan beragam topping favorit yang menarik dan menggugah selera.
            </p>
            <p>
                Sejak awal berdiri, kami selalu berkomitmen untuk menjaga konsistensi rasa dan kualitas pada setiap 
                produk yang kami sajikan. Donat kami dibuat dengan bahan-bahan berkualitas serta proses pembuatan 
                yang higienis sehingga menghasilkan tekstur yang lembut dan rasa yang nikmat.
            </p>
        </div>

        
        <div class="outlet-header">
    <h2 class="outlet-title">Outlet Kami</h2>
    <div class="outlet-underline"></div>
</div>

        <div class="galeri-grid" style="margin-top: 50px; padding: 0;">
            <div class="galeri-item">
                <img src="{{ asset('images/interior1.jpg') }}" alt="Interior 1">
            </div>
            <div class="galeri-item">
                <img src="{{ asset('images/interior2.jpg') }}" alt="Interior 2">
            </div>
        </div>
    </section>

    <footer class="footer-section">
    <div class="footer-container">
        <div class="footer-column">
            <h3>Kontak Kami</h3>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> Cabang Pusat Maw Maw Donut</li>
                <li><i class="fas fa-phone"></i> 081528844756</li>
                <li><i class="fas fa-envelope"></i> Mawmawdonut.Btg@Gmail.Com</li>
                <li class="jam-ops">Jam Operasional: 08.00 - 22.00 WIB</li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Link Cepat</h3>
            <ul>
                <li><a href="{{ url('/beranda') }}">Beranda</a></li>
                <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
                <li><a href="{{ url('/katalog') }}">Katalog Produk</a></li>
                <li><a href="#">Kategori</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Ikuti Kami</h3>
            <div class="social-icons">
                <a href="#"><img src="{{ asset('images/ig-icon.png') }}" alt="Instagram"></a>
                <a href="#"><img src="{{ asset('images/fb-icon.png') }}" alt="Facebook"></a>
            </div>
        </div>
    </div>
</footer>

    <div class="pattern-divider"></div>

</body>
</html>