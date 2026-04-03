<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MawMaw Donut</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start; /* Ubah ke flex-start agar mulai dari atas */
        min-height: 100vh; /* Gunakan min-height agar bisa discroll */
        background-color: #F27575;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        text-align: center;
        width: 100%;
        max-width: 380px;
        padding: 50px 20px; /* Memberi ruang atas & bawah agar bisa discroll dengan nyaman */
        box-sizing: border-box;
    }

    .logo-circle {
        width: 90px;  /* Ukuran lingkaran yang sudah kamu kecilkan */
        height: 90px;
        background-color: white;
        border-radius: 50%;
        margin: 0 auto -45px auto; /* Margin minus setengah dari height */
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .logo-circle img {
        width: 80%;
        border-radius: 50%;
    }

    .brand-name {
        color: white;
        font-size: 22px;
        font-weight: bold;
        margin-top: 60px; /* Memberi jarak agar teks brand tidak tertutup logo */
        margin-bottom: 25px;
    }

    .login-card {
        background-color: #FFFEFA;
        padding: 50px 30px 40px 30px;
        border-radius: 35px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }

    /* Sisanya biarkan seperti kode sebelumnya */
    .login-title {
        color: #F27575;
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .input-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-size: 13px;
        font-weight: bold;
    }

    .input-group input {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 15px;
        background-color: #FFDDE0;
        box-sizing: border-box;
        outline: none;
    }

    .btn-submit {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 15px;
        background-color: #F28585;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    .footer-text {
        color: white;
        margin-top: 30px;
        font-size: 14px;
        font-weight: bold;
        padding-bottom: 20px; /* Ruang tambahan di paling bawah */
    }
</style>
</head>
<body>

    <div class="container">
        <div class="logo-circle">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo MawMaw">
        </div>

        <div class="brand-name">MawMaw Donut</div>

        <div class="login-card">
            <div class="login-title">LOGIN</div>
            
            <form action="/login" method="POST">
                @csrf
                <div class="input-group">
                    <label>Masukkan Username</label>
                    <input type="text" name="username" placeholder="................................" required>
                </div>

                <div class="input-group">
                    <label>Masukkan Password</label>
                    <input type="password" name="password" placeholder="................................" required>
                </div>
                
                <button type="submit" class="btn-submit">Masuk</button>
            </form>
        </div>

        <div class="footer-text">since 2015</div>
    </div>

</body>
</html>