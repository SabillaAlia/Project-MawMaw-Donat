<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Maw Maw Donut</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            overflow-x: hidden;
        }


        /* --- NAVBAR --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background-color: #FFFEFA;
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
        }
        

        /* --- HERO KATALOG (Tampilan 1: Full Screen) --- */
        .katalog-hero {
            height: 100vh; 
            width: 100%;
            background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), 
                        url('{{ asset("images/interior_1.jpg") }}'); 
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-top: -75px; /* Menarik hero ke atas agar benar-benar full screen */
        }

        .katalog-hero::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 350px;
            background: linear-gradient(to bottom, rgba(255, 192, 203, 0) 0%, #FFC0CB 100%);
            z-index: 1;
        }

        .katalog-hero h1 {
            font-size: 72px; 
            color: white;
            font-weight: bold;
            text-shadow: 2px 2px 15px rgba(0,0,0,0.5);
            position: relative;
            z-index: 2;
        }

        /* --- SECTION PRODUK (Tampilan 2: Scroll Down) --- */
        .produk-container {
            padding: 80px 8%;
            background-color: #FFC0CB; 
            background-image: url('{{ asset("images/pattern-donut.png") }}');
            background-size: 400px;
            min-height: 100vh;
        }

        .katalog-header {
    display: flex;
    align-items: center;
    justify-content: center; /* Menjaga judul tetap di tengah secara default */
    width: 100%;
    padding: 10px 0;
    margin-bottom: 25px;
    position: relative; /* Penting sebagai patokan tombol */
    min-height: 50px; /* Menjaga tinggi header tetap stabil */
}

.category-box-title {
    background-color: #333;
    color: white;
    padding: 8px 25px;
    border-radius: 20px;
    font-weight: bold;
    text-align: center;
    white-space: nowrap;
    z-index: 1;
}

/* Tombol dipaksa ke kanan tanpa mendorong judul */
.btn-kategori-wrapper {
    position: absolute;
    right: 0; 
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
}

.btn-kategori {
    background-color: #ff8a8a;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 8px;
}
        /* --- GRID PRODUK --- */
        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .produk-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .produk-card:hover {
            transform: translateY(-10px);
        }

        .produk-img-wrapper img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .produk-info {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nama-produk {
            font-weight: bold;
            color: #F27575;
            font-size: 16px;
        }

        .harga-produk {
            font-weight: bold;
            color: #444;
            font-size: 14px;
            margin-top: 4px;
        }

        .love-icon {
            background-color: #F27575;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 60px 10%;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
        }

        .footer-column h3 {
            margin-bottom: 20px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
            color: #ccc;
        }

        .social-icons img {
            width: 30px;
            margin-right: 15px;
            filter: invert(1);
        }

        /* Tambahkan ini di dalam tag <style> di bagian atas */
.modal-overlay {
    display: none; /* WAJIB none agar tidak menghalangi tombol lain saat tertutup */
    position: fixed;
    z-index: 9999; /* Pastikan angka ini paling tinggi */
    top: 0; 
    left: 0;
    width: 100%; 
    height: 100%;
    background: rgba(0, 0, 0, 0.7); /* Background gelap transparan */
    backdrop-filter: blur(5px);
    justify-content: center;
    align-items: center;
}

/* Ukuran Kotak Modal lebih lebar */
.modal-content {
    background-color: #FFC0CB;
    width: 95%; /* Melebar sedikit dari sebelumnya */
    max-width: 550px; /* Batas lebar maksimal */
    border-radius: 25px;
    padding: 25px;
    position: relative;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Menghilangkan Kotak Putih Atas (Header Box) */
.header-box {
    display: none; /* Sembunyikan kotak putih yang mengganggu */
}

/* Area konten agar tulisan jelas */
.modal-scroll-area {
    background: rgba(255, 255, 255, 0.5); /* Putih transparan agar kontras */
    padding: 20px;
    border-radius: 20px;
    margin-top: 10px;
}

/* Mengganti Tulisan menjadi Pink Gelap agar mudah dibaca */
.modal-scroll-area h3 {
    color: #880e4f; /* Pink sangat gelap (Maroon-ish) */
    font-size: 1.2rem;
    margin-bottom: 5px;
    text-transform: uppercase;
    font-weight: 800;
}

.modal-scroll-area p {
    color: #4a001f; /* Pink gelap untuk isi teks */
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 15px;
    font-weight: 500;
}

/* Tombol Kembali di bawah */
.btn-kembali {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    border: none;
    border-radius: 12px;
    background: white;
    color: #880e4f;
    cursor: pointer;
    font-weight: bold;
    font-size: 1rem;
    transition: 0.3s;
}

.btn-kembali:hover {
    background: #f0f0f0;
}

.search-container {
    display: flex;
    align-items: center;
    justify-content: center;

    background: none; /* HAPUS background */
    width: auto;
    height: auto;
    
    cursor: pointer;
    margin-left: 10px;
}

/* WARNA IKON KACA PEMBESAR (Agar kontras di atas pink) */
.search-icon-nav {
    color: #F27575; /* jadi pink tanpa background */
    font-size: 18px;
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
                 <a href="#" onclick="keBeranda()">Beranda</a>
                 <a href="#" onclick="keTentang()">Tentang Kami</a>
                 <a href="#" onclick="keKatalog()" style="color: #F27575;">Katalog Produk</a>
                 <a href="https://wa.me/081528844756" class="btn-wa">Chat Via WhatsApp</a>

    <div class="search-container">
        <i class="fa-solid fa-magnifying-glass search-icon-nav"></i>
    </div>
</div>
                
    </nav>

    <section class="katalog-hero">
        <h1>Katalog Produk</h1>
    </section>

    <section class="produk-container">
        <div class="katalog-header">
    <div class="category-box-title">Kategori Box</div>

    <div class="btn-kategori-wrapper">
        <button class="btn-kategori" onclick="bukaKategori()">
            <i class="fa-solid fa-layer-group"></i> KATEGORI
        </button>
    </div>
</div>

        <div class="produk-grid">
    
    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/donattoping_isi3.jpg') }}" alt="Topping isi 3">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Topping isi 3</p>
                <p class="harga-produk">Rp : 15.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/donattoping_isi6.jpg') }}" alt="Topping isi 6">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Topping isi 6</p>
                <p class="harga-produk">Rp : 25.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/donattoping_isi9.jpg') }}" alt="Topping isi 9">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Topping isi 9</p>
                <p class="harga-produk">Rp : 38.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/donattoping_isi12.jpg') }}" alt="Topping isi 12">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Topping isi 12</p>
                <p class="harga-produk">Rp : 50.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/minitopingnampan.jpg') }}" alt="Mini Topping nampan">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Mini Topping nampan</p>
                <p class="harga-produk">Rp : 70.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/minitoping_isi15.jpg') }}" alt="Mini topping isi 15">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Mini topping isi 15</p>
                <p class="harga-produk">Rp : 35.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/minilumer_isi15.jpg') }}" alt="Mini Lumer isi 15">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Mini Lumer isi 15</p>
                <p class="harga-produk">Rp : 38.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/minitoping_isi30.jpg') }}" alt="Mini Topping isi 30">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Mini Topping isi 30</p>
                <p class="harga-produk">Rp : 70.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/babydonat_isi24.jpg') }}" alt="Baby donat isi 24">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Baby donat isi 24</p>
                <p class="harga-produk">Rp : 45.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/babydonat_isi48.jpg') }}" alt="Baby donat isi 48">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Baby donat isi 48</p>
                <p class="harga-produk">Rp : 90.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/jadul_isi10.jpg') }}" alt="Jadul isi 10">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Jadul isi 10</p>
                <p class="harga-produk">Rp : 25.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

    <div class="produk-card">
        <div class="produk-img-wrapper">
            <img src="{{ asset('images/kategori/susumalaysia.jpg') }}" alt="Susu Malaysia">
        </div>
        <div class="produk-info">
            <div>
                <p class="nama-produk">Susu Malaysia</p>
                <p class="harga-produk">Rp : 36.000</p>
            </div>
            <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
    </div>

</div>
    </section>

    <section class="produk-container" style="padding-top: 40px;">
        <div class="katalog-header">
            <div class="category-box-title">Bomboloni Standar</div>
        </div>

        <div class="produk-grid">
            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/chocolate.jpg') }}" alt="Chocolate">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Chocolate</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/cappucino.jpg') }}" alt="Cappucino">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">cappucino</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/tiramisu.jpg') }}" alt="Tiramisu">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Tiramisu</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/vanilla.jpg') }}" alt="Vanilla">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Vanilla</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/taro.jpg') }}" alt="Taro">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Taro/Ubee</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/greentea.jpg') }}" alt="Greentea">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Greentea</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/pineapplejam.jpg') }}" alt="Pineapple Jam">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Pineapple Jam</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/strawberryjam.jpg') }}" alt="Strawberry Jam">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Strawberry Jam</p>
                        <p class="harga-produk">Rp : 6.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>
        </div>
    </section>

    <section class="produk-container" style="padding-top: 40px; padding-bottom: 100px;">
        <div class="katalog-header">
            <div class="category-box-title">Bomboloni Premium</div>
        </div>

        <div class="produk-grid">
            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/nutella.jpg') }}" alt="Nutella">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Nutella / Hazelnut</p>
                        <p class="harga-produk">Rp : 9.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/ovomaltine.jpg') }}" alt="Ovomaltine">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Ovomaltine</p>
                        <p class="harga-produk">Rp : 10.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/lotus.jpg') }}" alt="Lotus">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Lotus</p>
                        <p class="harga-produk">Rp : 10.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/crazypeanut.jpg') }}" alt="Crazy Peanut">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Crazy Peanut</p>
                        <p class="harga-produk">Rp : 10.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/chococrunchy.jpg') }}" alt="Choco Crunchy">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Choco Crunchy</p>
                        <p class="harga-produk">Rp : 9.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-img-wrapper">
                    <img src="{{ asset('images/kategori/cheesecream.jpg') }}" alt="Cheese Cream">
                </div>
                <div class="produk-info">
                    <div>
                        <p class="nama-produk">Cheese Cream</p>
                        <p class="harga-produk">Rp : 10.000</p>
                    </div>
                    <div class="love-icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>
        </div>
    </section>

   <section class="produk-container" style="padding-top: 0; padding-bottom: 30px; margin-top: -40px;">
    
    <div class="katalog-header" style="margin-bottom: 25px; text-align: center;">
        <div class="category-box-title" style="
            display: inline-block;
            background-color: #333333; 
            color: white; 
            padding: 10px 40px; 
            border-radius: 25px; 
            font-size: 20px; 
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        ">
            Tersedia Dalam Box
        </div>
    </div>

    <div class="produk-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; max-width: 900px; margin: 0 auto; padding: 0 10px;">
        
        <div class="produk-card" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="produk-img-wrapper" style="width: 100%; padding-bottom: 100%; position: relative; overflow: hidden;">
                <img src="{{ asset('images/kategori/box_isi3.jpg') }}" alt="ISI 3" 
                     style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="text-align: center; padding: 6px 0;">
                <span style="background-color: #ff5e62; color: white; padding: 2px 10px; border-radius: 10px; font-weight: bold; font-size: 10px;">ISI 3</span>
                <p class="harga-produk" style="margin-top: 2px; font-size: 11px; font-weight: bold; color: #333;">Rp. 0</p>
            </div>
        </div>

        <div class="produk-card" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="produk-img-wrapper" style="width: 100%; padding-bottom: 100%; position: relative; overflow: hidden;">
                <img src="{{ asset('images/kategori/box_isi6.jpg') }}" alt="ISI 6" 
                     style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="text-align: center; padding: 6px 0;">
                <span style="background-color: #ff5e62; color: white; padding: 2px 10px; border-radius: 10px; font-weight: bold; font-size: 10px;">ISI 6</span>
                <p class="harga-produk" style="margin-top: 2px; font-size: 11px; font-weight: bold; color: #333;">Rp. 0</p>
            </div>
        </div>

        <div class="produk-card" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="produk-img-wrapper" style="width: 100%; padding-bottom: 100%; position: relative; overflow: hidden;">
                <img src="{{ asset('images/kategori/box_isi9.jpg') }}" alt="ISI 9" 
                     style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="text-align: center; padding: 6px 0;">
                <span style="background-color: #ff5e62; color: white; padding: 2px 10px; border-radius: 10px; font-weight: bold; font-size: 10px;">ISI 9</span>
                <p class="harga-produk" style="margin-top: 2px; font-size: 11px; font-weight: bold; color: #333;">Rp. 0</p>
            </div>
        </div>

        <div class="produk-card" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="produk-img-wrapper" style="width: 100%; padding-bottom: 100%; position: relative; overflow: hidden;">
                <img src="{{ asset('images/kategori/box_isi12.jpg') }}" alt="ISI 12" 
                     style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="text-align: center; padding: 6px 0;">
                <span style="background-color: #ff5e62; color: white; padding: 2px 10px; border-radius: 10px; font-weight: bold; font-size: 10px;">ISI 12</span>
                <p class="harga-produk" style="margin-top: 2px; font-size: 11px; font-weight: bold; color: #333;">Rp. 0</p>
            </div>
        </div>

    </div>
</section>

    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h3>Kontak Kami</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Cabang Pusat Maw Maw Donut</li>
                    <li><i class="fas fa-phone"></i> 081528844756</li>
                    <li>Mawmawdonut.Btg@Gmail.Com</li>
                    <li>Jam Operasional: 08.00 - 22.00 WIB</li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Ikuti Kami</h3>
                <div class="social-icons">
                    <img src="{{ asset('images/ig-icon.png') }}" alt="Instagram">
                    <img src="{{ asset('images/fb-icon.png') }}" alt="Facebook">
                </div>
            </div>
        </div>
    

    <div id="modalKategori" class="modal-overlay">
    <div class="modal-content">
        <span class="close-btn" onclick="tutupKategori()">&times;</span>
        
        <div class="modal-scroll-area">
            <h3>TOPING</h3>
            <p>Coklat Chips, Coklat Kacang, Coklat Oreo, Coklat Keju, Coklat Meses, Mentega Meses, Vanila Kacang, Vanila Karamel, Cappucino, Tiramisu, Greentea, Strawberry, Red Velvet, Taro</p>

            <h3>LUMER</h3>
            <p>Coklat, Vanilla, Tiramisu, Cappucino, Greentea, Strawberry, Taro Blueberry, Nanas</p>

            <h3>SUSU MALAYSIA</h3>
            <p>Original, Coklat, Milo, Red Velvet, Melon, Taro</p>
        </div>

        <button class="btn-kembali" onclick="tutupKategori()">Kembali ke Katalog</button>
    </div>
</div>
    <script>
    function bukaKategori() {
        // Mencari elemen dengan ID modalKategori dan mengubah display menjadi flex
        document.getElementById('modalKategori').style.display = 'flex';
    }

    function tutupKategori() {
        // Mengubah kembali display menjadi none untuk menyembunyikan
        document.getElementById('modalKategori').style.display = 'none';
    }

    // Menutup modal jika user klik di area hitam (luar kotak pink)
    window.onclick = function(event) {
        let modal = document.getElementById('modalKategori');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    function keBeranda() {
        window.location.href = "{{ url('/beranda') }}";
    }

    function keTentang() {
        window.location.href = "{{ url('/tentang') }}";
    }

    function keKatalog() {
        window.location.href = "{{ url('/katalog') }}";
    }
    }
</script>
</body>
</html>