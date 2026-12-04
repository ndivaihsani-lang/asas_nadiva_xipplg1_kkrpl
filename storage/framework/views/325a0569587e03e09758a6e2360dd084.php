<!DOCTYPE html>
<html>
<head>
    <title>Dashboard PPLG</title>
    <style>
        body {
            font-family: Arial;
            background-color: #F2F7FF;
            margin: 0;
        }

        .header {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            border: 1px solid #B9C9DD;
        }

        .logo {
            font-weight: bold;
            font-size: 22px;
            color: #0A2A6B;
        }

        .logo span {
            color: #3A9AD9;
            font-size: 13px;
            display: block;
        }

        .menu a {
            color: #0A2A6B;
            text-decoration: none;
            margin-left: 15px;
        }

        .menu .aktif {
            background: #BDDDFF;
            padding: 7px 12px;
            border-radius: 15px;
        }
        .isi {
            width: 90%;
            max-width: 1000px;
            margin: auto;
            padding-bottom: 20px;
        }

        .kotak-biru {
            background: #BDDDFF;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
        }

        .kotak-biru h1 {
            color: #0A2A6B;
            margin: 0;
        }

        .kotak-biru p {
            color: #0A2A6B;
        }

        .tombol {
            background: white;
            color: #1A6FA8;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            border: 1px solid #7AB8E8;
            display: inline-block;
            margin-top: 10px;
        }

        .tiga-kotak {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .kotak {
            background: white;
            border: 1px solid #7AA8D2;
            border-radius: 12px;
            padding: 20px;
            flex: 1;
        }

        .kotak h3 {
            color: #0A2A6B;
        }

        .footer {
            text-align: center;
            color: grey;
            font-size: 12px;
            margin-top: 25px;
        }

    {
            .tiga-kotak {
                flex-direction: column;
                max-width: 600px
            }
            .header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            PPLG
            <span>Jurusan PPLG</span>
        </div>
        <div class="menu">
            <a href="/dashboard" class="aktif">Dashboard</a>
            <a href="/data-guru">Data Guru</a>
            <a href="/about">About</a>
        </div>
    </div>

    <!-- ISI -->
    <div class="isi">

        <!-- kotak biru -->
        <div class="kotak-biru">
            <h1>Dashboard Jurusan PPLG</h1>
            <p>Selamat datang di Dashboard Jurusan Pengembangan Perangkat Lunak & Gim</p>
            <a href="/data-guru" class="tombol">Lihat Data Lengkap -></a>
        </div>

        <!-- 3 kotak -->
        <div class="tiga-kotak">
            <div class="kotak">
                <h3>Lab Komputer</h3>
                <p>20 Unit PC - Siap Digunakan</p>
            </div>
            <div class="kotak">
                <h3>Ruang Praktik PPLG</h3>
                <p>Kelas Praktik - Proyek Siswa</p>
            </div>
            <div class="kotak">
                <h3>Perpustakaan Digital</h3>
                <p>Materi & Referensi Online</p>
            </div>
        </div>

        <div class="footer">
            © 2026 Jurusan PPLG
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\projct-asas_nadiva_xipplg1-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>