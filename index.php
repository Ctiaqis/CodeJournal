<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Semangat Ngoding</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

    <style>
        /* THEME: CSS VARIABLES (light / dark) */
        body.light-mode {
            --bg: #ffffff;
            --text: #111111;
            --nav-bg: #f8f9fa;
            --card-bg: #ffffff;
            --muted: #6c757d;
            --section-bg: #f1f3f5;
            background-color: var(--bg);
            color: var(--text);
            transition: background .25s ease, color .25s ease;
        }

        body.dark-mode {
            --bg: #0b0c0d;
            --text: #e9ecef;
            --nav-bg: #1b1b1b;
            --card-bg: #121214;
            --muted: #adb5bd;
            --section-bg: #111213;
            background-color: var(--bg);
            color: var(--text);
            transition: background .25s ease, color .25s ease;
        }

        .navbar {
            background-color: var(--nav-bg) !important;
            transition: background .25s ease;
        }

        .navbar .navbar-brand,
        .navbar .nav-link {
            color: var(--text) !important;
        }

        /* Card di luar profil */
        #article .card,
        #schedule .card {
            background-color: var(--card-bg);
            color: var(--text);
            transition: background .25s ease, color .25s ease;
        }

        .bg-body-secondary {
            background-color: var(--section-bg) !important;
        }

        .text-dark {
            color: var(--text) !important;
        }

        .text-body-secondary {
            color: var(--muted) !important;
        }

        footer .bi {
            color: var(--text) !important;
            opacity: 0.95;
            transition: color .2s ease;
        }

        /* MODE TOGGLE */
        .mode-toggle {
            display: inline-flex;
            gap: 10px;
            background-color: rgba(0, 0, 0, 0.04);
            padding: 5px 10px;
            border-radius: 10px;
            align-items: center;
        }

        .mode-toggle button {
            border: none;
            background-color: transparent;
            padding: 5px 8px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            color: var(--text);
        }

        .mode-toggle button.active {
            background-color: #0d6efd;
            color: white;
        }

        body.dark-mode .mode-toggle button,
        body.dark-mode .mode-toggle .bi {
            color: var(--text) !important;
        }

        /* HERO */
        #hero .display-4,
        #hero .lead,
        #hero h6 {
            color: #fff;
        }

        #hero .highlight-text {
            color: #FF66CC;
            /* Warna pink */
        }

        #gallery h1,
        #article h1,
        #schedule h2,
        #profile h2 {
            color: var(--text);
        }

        .card .text-body-secondary {
            color: var(--muted) !important;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            filter: invert(0.9);
        }

        /* PERUBAHAN CSS PROFIL */
        .profile-frame {
            border-radius: 12px;
            padding: 0.9rem;
            border: 2px solid transparent;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.02)) padding-box,
                linear-gradient(90deg, #1e88e5, #7c4dff) border-box;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .profile-frame:hover {
            transform: translateY(-6px);
            box-shadow: 0 0 30px rgba(124, 77, 255, 0.45);
        }

        .profile-inner {
            background-color: #ffffff;
            color: #111111;
            border-radius: 10px;
            padding: 1.25rem;
        }

        .profile-avatar-wrap {
            display: inline-block;
            padding: 6px;
            border-radius: 999px;
            background: linear-gradient(135deg, #1e88e5, #7c4dff);
        }

        .profile-avatar {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            display: block;
            border: 6px solid #ffffff;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.18);
        }

        #profile .table,
        #profile .table td,
        #profile .table th {
            background-color: transparent !important;
            color: #111111 !important;
            vertical-align: middle;
            /* Mengurangi padding vertikal agar lebih rapat */
            padding-top: 0.3rem;
            padding-bottom: 0.3rem;
        }

        #profile .table th {
            color: #6c757d !important;
            font-weight: 600;
            /* Lebar otomatis & hapus padding */
            width: auto;
            padding-left: 0;
        }

        /* Atur kolom titik dua */
        #profile .table .profile-colon {
            width: 25px;
            /* Lebar tetap untuk titik dua */
            text-align: center;
            padding-left: 0;
            padding-right: 0;
        }

        /* Atur kolom data */
        #profile .table td:last-child {
            padding-left: 0.75rem;
            /* Jarak dari titik dua ke data */
        }


        @media (max-width: 767px) {
            #profile .w-75 {
                width: 100% !important;
            }

            #profile h4 {
                text-align: center;
                margin-top: 1.5rem;
            }

            .profile-avatar {
                width: 140px;
                height: 140px;
            }
        }

        /* Akhir dari CSS Profil */
        /* small tweak */
        .navbar .nav-link:hover {
            opacity: .9;
        }

        /* Warna icon hamburger */
        .navbar-toggler-icon {
            /* default (light mode) tetap gelap */
            filter: invert(0);
        }

        /* Saat dark mode → jadikan putih */
        body.dark-mode .navbar-toggler-icon {
            filter: invert(1);
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .footer {
            margin-top: auto;
            padding: 24px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .footer-icons {
            display: flex;
            gap: 8px;
        }

        .footer i.h2 {
            line-height: 1;
        }

        .footer-text {
            margin-top: 4px;
        }
    </style>
</head>

<body class="light-mode">
    <nav class="navbar navbar-expand-lg bg-body-secondary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Code Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#topic">Topic</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php" target="_blank">Login</a>
                    </li>
                </ul>

                <div class="ms-3 mode-toggle">
                    <button id="lightBtn" class="active" aria-pressed="true" title="Light mode"><i
                            class="bi bi-sun-fill"></i></button>
                    <button id="darkBtn" aria-pressed="false" title="Dark mode"><i class="bi bi-moon-fill"></i></button>
                </div>
            </div>
        </div>
    </nav>

    <section id="hero" class="d-flex align-items-center p-5 text-white" style="
    background-image: linear-gradient(to right, rgba(0,0,0,0.3), rgba(0,0,0,0.6)), url('img/banner.jpg');
    background-size: cover;
    background-position: center;
    min-height: 60vh;">

        <div class="container">
            <div class="d-flex justify-content-end">
                <div class="col-md-7 text-end">
                    <h1 class="fw-bold display-4">Serba-Serbi <span class="highlight-text">Ngoding</span></h1>
                    <h4 class="lead">Belajar dan memahami konsep dasar pemrograman disertai contoh dan tutorial berbagai
                        bahasa
                        pemrograman seperti HTML, CSS, JavaScript, Python, dan C++.</h4>
                    <h6>
                        <span id="tanggal"></span>
                        <span id="jam"></span>
                    </h6>
                </div>
            </div>
        </div>
    </section>

    <!-- topic begin -->
    <section id="topic" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Topic</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                while ($row = $hasil->fetch_assoc()) {
                ?>
                    <div class="col">
                        <div class="card h-100">
                            <img src="img/<?= $row["gambar"] ?>" class="card-img-top" alt="..." />
                            <div class="card-body">
                                <h5 class="card-title"><?= $row["judul"] ?></h5>
                                <p class="card-text">
                                    <?= $row["isi"] ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">
                                    <?= $row["tanggal"] ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- topic end -->

    <section id="schedule" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Jadwal Kuliah & Kegiatan Mahasiswa</h2>

            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-9">

                    <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center bg-primary text-white">Senin</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <strong>09:30 - 12:00</strong>
                                            <br />Probabilitas dan Statistik<br />
                                            <small>Ruang H.5.11</small>
                                        </li>
                                        <hr />
                                        <li>
                                            <strong>15:30 - 18:00</strong>
                                            <br />Logika Informatika<br />
                                            <small>Ruang H.3.9</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center bg-success text-white">Selasa</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <strong>10:20 - 12:00</strong>
                                            <br />Basis Data Praktek<br />
                                            <small>Ruang D.2.K</small>
                                        </li>
                                        <hr />
                                        <li>
                                            <strong>12:30 - 14.10</strong>
                                            <br />Pemrograman Berbasis Web<br />
                                            <small>Ruang D.2.J</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center bg-danger text-white">Rabu</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <strong>09:30 - 12:00</strong>
                                            <br />Rekayasa Perangkat Lunak<br />
                                            <small>Ruang H.3.10</small>
                                        </li>
                                        <hr />
                                        <li>
                                            <strong>12:30 - 15:00</strong>
                                            <br />Kriptografi<br />
                                            <small>Ruang H.5.9</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center bg-dark text-white">Kamis</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <strong>10:20 - 12:00</strong>
                                            <br />Basis Data Teori<br />
                                            <small>Ruang H.5.6</small>
                                        </li>
                                        <hr />
                                        <li>
                                            <strong>12:30 - 15:00</strong>
                                            <br />Sistem Operasi<br />
                                            <small>Ruang H.3.10</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center bg-info text-white">Jumat</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <strong>13:00 - 15:00</strong>
                                            <br />Data Mining<br />
                                            <small>Ruang H.4.3</small>
                                        </li>
                                        <hr />
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center" style="background: #ffa407; color:#000">Sabtu</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <strong>08:30 - 12:00</strong>
                                            <br />Doscom University<br />
                                            <small>(Ruang mengikuti arahan)</small>
                                        </li>
                                        <hr />
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header text-center bg-secondary text-white">Minggu</div>
                                <div class="card-body">
                                    <ul class="list-unstyled small mb-0">
                                        <li>
                                            <br />Tidak ada jadwal<br />
                                        </li>
                                        <hr />
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <section id="gallery" class="text-center p-5 bg-body-secondary">
        <div class="container">
            <h1 class="fw-bold displa-4 pb-3">Gallery</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/photo1.jpg" class="d-block w-100" alt="..." />
                    </div>
                    <div class="carousel-item">
                        <img src="img/photo2.webp" class="d-block w-100" alt="..." />
                    </div>
                    <div class="carousel-item">
                        <img src="img/photo3.png" class="d-block w-100" alt="..." />
                    </div>
                    <div class="carousel-item">
                        <img src="img/photo4.jpg" class="d-block w-100" alt="..." />
                    </div>
                    <div class="carousel-item">
                        <img src="img/photo5.webp" class="d-block w-100" alt="..." />
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <section id="profile" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Profil Mahasiswa</h2>

            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-9">
                    <div class="profile-frame">
                        <div class="profile-inner">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 text-center mb-3 mb-md-0">
                                    <div class="profile-avatar-wrap">
                                        <img src="img/fotoku.jpg" alt="Foto Mahasiswa" class="profile-avatar">
                                    </div>
                                </div>

                                <div class="col-12 col-md-8">
                                    <h4 class="fw-semibold mb-3">Damia Balqis Setyodhiyauddin</h4>

                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <th scope="row">NIM</th>
                                                <td class="profile-colon">:</td>
                                                <td>A11.2024.15803</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Program Studi</th>
                                                <td class="profile-colon">:</td>
                                                <td>Teknik Informatika</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Email</th>
                                                <td class="profile-colon">:</td>
                                                <td>1112415803@mhs.dinus.ac.id</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Telepon</th>
                                                <td class="profile-colon">:</td>
                                                <td>+62 812 2682 1148</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Alamat</th>
                                                <td class="profile-colon">:</td>
                                                <td>Perumahan Dinar Mas, Jl. Dinar Mas Utara 1 No. 72</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center bg-danger-subtle text-center">
        <div class="footer-icons">
            <a href="https:/www.instagram.com/udinusofficial">
                <i class="bi bi-instagram h2 text-dark"></i></a>
            <a href="https://twitter.com/udinusofficial">
                <i class="bi bi-twitter h2 text-dark"></i></a>
            <a href="https://wa.me/+6281226821148">
                <i class="bi bi-whatsapp h2 text-dark"></i></a>
        </div>
        <div class="footer-text"> Damia Balqis Setyodhiyauddin &copy; 2025</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script type="text/javascript">
        window.setTimeout("tampilWaktu()", 1000);

        function tampilWaktu() {
            var waktu = new Date();
            var bulan = waktu.getMonth() + 1;

            setTimeout("tampilWaktu()", 1000);
            document.getElementById("tanggal").innerHTML = waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
            document.getElementById("jam").innerHTML = waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();
        }

        const body = document.body;
        const lightBtn = document.getElementById('lightBtn');
        const darkBtn = document.getElementById('darkBtn');

        darkBtn.addEventListener('click', () => {
            body.classList.remove('light-mode');
            body.classList.add('dark-mode');
            darkBtn.classList.add('active');
            lightBtn.classList.remove('active');
        });

        lightBtn.addEventListener('click', () => {
            body.classList.remove('dark-mode');
            body.classList.add('light-mode');
            lightBtn.classList.add('active');
            darkBtn.classList.remove('active');
        });
    </script>
</body>

</html>