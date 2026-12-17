<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Daily Journal - 16210</title>
    
    <link rel="icon" href="img/logo.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --udinus-blue: #112b58;
            --udinus-gold: #fdb913;
            --page-bg: #f4f6f9;
            --surface-bg: #ffffff;
            --body-text: #212529;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--page-bg);
            color: var(--body-text);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        body.dark-mode {
            --page-bg: #121826;
            --surface-bg: #1f2937;
            --body-text: #f3f4f6;
        }

        body.dark-mode .navbar,
        body.dark-mode .card-glass,
        body.dark-mode .card {
            background-color: var(--surface-bg) !important;
        }

        body.dark-mode .navbar-brand,
        body.dark-mode .nav-link,
        body.dark-mode .card-title,
        body.dark-mode .card-text,
        body.dark-mode .text-dark,
        body.dark-mode .text-secondary,
        body.dark-mode .text-muted,
        body.dark-mode .table {
            color: var(--body-text) !important;
        }

        body.dark-mode .bg-aesthetic {
            background-image: radial-gradient(rgba(253, 185, 19, 0.2) 1.5px, transparent 1.5px);
        }
        
        .bg-udinus {
            background-color: var(--udinus-blue); 
        }

        .text-gold {
            color: var(--udinus-gold) !important;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .animate-fade-up {
            animation: fadeInUp 1s ease-out forwards;
            opacity: 0;
        }

        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .delay-4 { animation-delay: 0.8s; }

        .img-floating {
            animation: float 4s ease-in-out infinite;
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 25px rgba(17, 43, 88, 0.15) !important;
        }

        .gallery-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .carousel-img {
            height: 450px;
            object-fit: cover;
            width: 100%;
        }

        .profile-img {
            width: 220px; 
            height: 220px; 
            border: 5px solid var(--udinus-gold); 
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .nav-link {
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: var(--udinus-blue) !important;
            font-weight: 600;
        }

        .bg-aesthetic {
            background-image: radial-gradient(rgba(17, 43, 88, 0.1) 1.5px, transparent 1.5px);
            background-size: 25px 25px;
        }

        .particle {
            position: absolute;
            z-index: 0;
            opacity: 0.6;
            animation: float 6s ease-in-out infinite;
        }

        .blob-bg {
            position: absolute;
            top: -5%;
            left: 50%;
            transform: translateX(-50%);
            width: 250px;
            height: 250px;
            background: linear-gradient(135deg, var(--udinus-gold) 0%, #ffe399 100%);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            z-index: -1;
            animation: blob-morph 6s ease-in-out infinite alternate;
        }

        @keyframes blob-morph {
            0% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>

    <!-- 1. NAVIGASI -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top shadow-sm py-3 animate-fade-up">
        <div class="container">
                <i class="bi bi-journal-bookmark-fill text-gold me-2"></i>Daily Journal
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1 gap-lg-3">
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium px-3" href="#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium px-3" href="#article">Article</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium px-3" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium px-3" href="#schedule">Schedule</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium px-3" href="#profile">Profile</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium px-3" href="login.php" target="_blank">Login</a></li>
                </ul>
                <div class="d-flex gap-2 ms-lg-3 mt-3 mt-lg-0" aria-label="Pengaturan tema">
                    <button id="darkModeButton" type="button" class="btn btn-sm btn-dark">
                        <i class="bi bi-moon-stars-fill me-1"></i> Dark
                    </button>
                    <button id="lightModeButton" type="button" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-sun-fill me-1"></i> Light
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- 2. HERO -->
        <section id="hero" class="bg-udinus py-5">
            <div class="container py-5">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12 col-md-6 order-2 order-md-1 text-center text-md-start mt-5 mt-md-0 animate-fade-up delay-1">
                        <h1 class="fw-bold display-5 mb-3 text-white lh-base">
                            Create Memories, <br> Save <span class="text-gold">Memories</span>
                        </h1>
                        <p class="text-white-50 fs-5 mb-4">
                            Mencatat semua kegiatan perkuliahan dan keseharian.
                        </p>
                        <a href="#schedule" class="btn rounded-pill px-4 py-2 fw-bold shadow-sm" style="background-color: var(--udinus-gold); color: var(--udinus-blue);">
                            Lihat Jadwal <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <p class="text-white fw-Poppins mt-4 mb-0" style= "font:100% Poppins, sans-serif; font-size: 0.9rem;">
                            <span id="tanggal"></span>
                            <span id="jam"></span>
                        </p>
                    </div>
                    <div class="col-12 col-md-5 order-1 order-md-2 text-center animate-fade-up delay-2">
                        <img src="cover.jpeg" alt="Hero Image" class="shadow-lg object-fit-cover rounded-4 img-floating" style="max-width: 100%; height: 350px; border: 4px solid var(--udinus-gold);">
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. ARTICLE -->
        <section id="article" class="container py-5 mt-4 animate-fade-up delay-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: var(--udinus-blue);">Article</h2>
            </div>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                while ($row = $hasil->fetch_assoc()) {
                ?>
                    <!-- col begin -->
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-4 card-hover overflow-hidden">
                            <img src="img/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top gallery-img" alt="<?= htmlspecialchars($row['judul']) ?>" />
                            <div class="card-body text-center p-4">
                                <h6 class="card-title fw-bold text-dark mb-3"><?= htmlspecialchars($row['judul']) ?></h6>
                                <p class="card-text text-secondary" style="font-size: 0.85rem;">
                                    <?= htmlspecialchars($row['isi']) ?>
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center pb-3">
                                <small class="text-muted"><?= $row['tanggal'] ?></small>
                            </div>
                        </div>
                    </div>
                    <!-- col end -->
                <?php
                }
                ?>
            </div>
        </section>

        <!-- 4. GALLERY -->
        <section id="gallery" class="bg-udinus py-5 mt-5 animate-fade-up">
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-white">Gallery</h2>
                </div>
                <div id="carouselExampleIndicators" class="carousel slide shadow-lg mx-auto rounded-4 overflow-hidden" data-bs-ride="carousel" style="max-width: 800px; border: 3px solid var(--udinus-gold);">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="1.jpeg" class="d-block w-100 carousel-img" alt="Gallery 1">
                        </div>
                        <div class="carousel-item">
                            <img src="2.jpeg" class="d-block w-100 carousel-img" alt="Gallery 2">
                        </div>
                        <div class="carousel-item">
                            <img src="3.jpeg" class="d-block w-100 carousel-img" alt="Gallery 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 5. SCHEDULE -->
<section id="schedule" class="position-relative py-5 mt-5 animate-fade-up delay-3 bg-aesthetic overflow-hidden">
    <!-- Partikel Dekorasi (Bintang-bintang) -->
    <i class="bi bi-stars particle text-gold img-floating" style="top: 10%; left: 5%; font-size: 2.5rem;"></i>
    <i class="bi bi-star-fill particle" style="top: 20%; right: 10%; font-size: 1.5rem; color: var(--udinus-blue); opacity: 0.3;"></i>
    <i class="bi bi-moon-stars-fill particle img-floating" style="bottom: 5%; left: 15%; font-size: 2rem; color: var(--udinus-blue); animation-delay: 1s;"></i>
    <i class="bi bi-sparkles particle text-gold" style="bottom: 10%; right: 8%; font-size: 2rem;"></i>

    <div class="container position-relative z-1">
        <div class="text-center mb-5">
            <span class="badge rounded-pill mb-2 px-3 py-2" style="background-color: var(--udinus-gold); color: var(--udinus-blue);">📅 My Timeline</span>
            <h2 class="fw-bold" style="color: var(--udinus-blue);">Jadwal Kuliah & Kegiatan</h2>
        </div>
        
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center text-center">
            <!-- Senin -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 border-top border-4 card-hover rounded-4 card-glass" style="border-color: var(--udinus-blue) !important;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--udinus-blue);">Senin ☕</h5>
                        <p class="mb-0 fw-semibold">07:00 - 09:30</p>
                        <p class="mb-0 text-dark">Logika Informatika</p>
                        <p class="text-muted small mb-3">Ruang H.3.8</p>
                        <hr class="text-muted opacity-25">
                        <p class="mb-0 fw-semibold">09:30 - 12:00</p>
                        <p class="mb-0 text-dark">Probab & Statistik</p>
                        <p class="text-muted small mb-3">Ruang H.4.1</p>
                        <hr class="text-muted opacity-25">
                        <p class="mb-0 fw-semibold">16:20 - 18:00</p>
                        <p class="mb-0 text-dark">Basis Data</p>
                        <p class="text-muted small mb-0">Ruang H.4.9</p>
                    </div>
                </div>
            </div>

            <!-- Selasa -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 border-top border-4 card-hover rounded-4 card-glass" style="border-color: var(--udinus-blue) !important;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--udinus-blue);">Selasa 💻</h5>
                        <p class="mb-0 fw-semibold">14:10 - 15:50</p>
                        <p class="mb-0 text-dark">Pemrograman Web</p>
                        <p class="text-muted small mb-0">Ruang H.7.1</p>
                    </div>
                </div>
            </div>

            <!-- Rabu -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 border-top border-4 card-hover rounded-4 card-glass" style="border-color: var(--udinus-blue) !important;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--udinus-blue);">Rabu 💡</h5>
                        <p class="mb-0 fw-semibold">09:30 - 12:00</p>
                        <p class="mb-0 text-dark">Rekayasa Perangkat Lunak</p>
                        <p class="text-muted small mb-3">Ruang H.5.10</p>
                        <hr class="text-muted opacity-25">
                        <p class="mb-0 fw-semibold">12:30 - 15:00</p>
                        <p class="mb-0 text-dark">Kriptografi</p>
                        <p class="text-muted small mb-0">KULINO</p>
                    </div>
                </div>
            </div>

            <!-- Kamis -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 border-top border-4 card-hover rounded-4 card-glass" style="border-color: var(--udinus-blue) !important;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--udinus-blue);">Kamis 📚</h5>
                        <p class="mb-0 fw-semibold">08:40 - 10:20</p>
                        <p class="mb-0 text-dark">Basis Data</p>
                        <p class="text-muted small mb-3">Ruang H.7.1</p>
                        <hr class="text-muted opacity-25">
                        <p class="mb-0 fw-semibold">12:30 - 15:00</p>
                        <p class="mb-0 text-dark">Sistem Operasi</p>
                        <p class="text-muted small mb-0">Ruang H.3.1</p>
                    </div>
                </div>
            </div>

            <!-- Jumat -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 border-top border-4 card-hover rounded-4 card-glass" style="border-color: var(--udinus-blue) !important;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--udinus-blue);">Jumat 🚀</h5>
                        <p class="mb-0 fw-semibold">09:30 - 12:00</p>
                        <p class="mb-0 text-dark">Penambangan Data</p>
                        <p class="text-muted small mb-0">KULINO</p>
                    </div>
                </div>
            </div>

            <!-- Holiyeay -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 border-top border-4 card-hover rounded-4 card-glass" style="border-color: var(--udinus-gold) !important;">
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        <h5 class="fw-bold text-warning mb-4 text-gold">Holiyeay ✨</h5>
                        <p class="mb-2 fw-medium text-dark">🎮 LCC</p>
                        <p class="mb-2 fw-medium text-dark">👟 Cuci Sepatu</p>
                        <p class="mb-2 fw-medium text-dark">📝 Selesaikan Tugas</p>
                        <p class="mb-2 fw-medium text-dark">📖 Belajar</p>
                        <p class="mb-0 fw-medium text-dark">🎬 Movie Time</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- 6. PROFILE -->
<section id="profile" class="container position-relative py-5 mt-5 mb-5 animate-fade-up">
    <!-- Partikel Lucu Profil -->
    <i class="bi bi-balloon-heart-fill particle text-gold img-floating" style="top: -5%; right: 20%; font-size: 3rem;"></i>

    <div class="text-center mb-5">
        <span class="badge rounded-pill mb-2 px-3 py-2" style="background-color: var(--udinus-blue); color: #fff;">👤 About Me</span>
        <h2 class="fw-bold" style="color: var(--udinus-blue);">Profil Mahasiswa</h2>
    </div>
    
    <div class="row align-items-center justify-content-center">
        <!-- Foto Profil dengan Background Blob Estetik -->
        <div class="col-12 col-md-4 text-center mb-5 mb-md-0 position-relative">
            <!-- Background Blob -->
            <div class="blob-bg"></div>
            <!-- Foto Utama -->
            <img src="foto dhinie4.jpeg" alt="Dhinie Lathifatu" class="rounded-circle profile-img object-fit-cover img-floating position-relative z-1" style="object-position: center top;">
        </div>
        
        <div class="col-12 col-md-7">
            <div class="card shadow-lg border-0 rounded-4 card-glass" style="border-bottom: 5px solid var(--udinus-blue) !important;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold d-inline-block" style="color: var(--udinus-blue);">Dhinie Lathifatu Wachidia</h3>
                        <i class="bi bi-patch-check-fill text-gold ms-2 fs-4" title="Verified Student"></i>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mx-auto mb-0" style="max-width: 500px;">
                            <tbody>
                                <tr class="border-bottom border-light">
                                    <td class="text-muted fw-medium w-auto"><i class="bi bi-person-badge me-2 text-gold"></i> NIM</td>
                                    <td class="fw-bold" style="color: var(--udinus-blue);">: A11.2025.16210</td>
                                </tr>
                                <tr class="border-bottom border-light">
                                    <td class="text-muted fw-medium"><i class="bi bi-book me-2 text-gold"></i> Program Studi</td>
                                    <td class="fw-bold" style="color: var(--udinus-blue);">: Teknik Informatika</td>
                                </tr>
                                <tr class="border-bottom border-light">
                                    <td class="text-muted fw-medium"><i class="bi bi-building me-2 text-gold"></i> Fakultas</td>
                                    <td class="fw-bold" style="color: var(--udinus-blue);">: Teknologi Cerdas</td>
                                </tr>
                                <tr class="border-bottom border-light">
                                    <td class="text-muted fw-medium"><i class="bi bi-envelope-at me-2 text-gold"></i> Email</td>
                                    <td class="fw-bold text-nowrap" style="color: var(--udinus-blue);">: 111202516210@mhs.dinus.ac.id</td>
                                </tr>
                                <tr class="border-bottom border-light">
                                    <td class="text-muted fw-medium"><i class="bi bi-telephone me-2 text-gold"></i> Telepon</td>
                                    <td class="fw-bold" style="color: var(--udinus-blue);">: 081328609335</td>
                                </tr>
                                <tr class="border-bottom border-light">
                                    <td class="text-muted fw-medium"><i class="bi bi-geo-alt me-2 text-gold"></i> Alamat</td>
                                    <td class="fw-bold" style="color: var(--udinus-blue);">: Kendal, Jawa Tengah</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

    <!-- 7. FOOTER -->
    <footer class="text-center py-4 mt-5" style="background-color: var(--udinus-blue);">
        <div class="container">
            <div class="mb-3 fs-4">
                <a href="https://www.instagram.com/dhinielathifatu?mdxt=MXE4cmZ6dTMwejlwcQ==" class="text-gold text-decoration-none mx-2 card-hover d-inline-block"><i class="bi bi-instagram"></i></a>
                <a href="https://wa.me/6281328609335" target="_blank" class="text-gold text-decoration-none mx-2 card-hover d-inline-block"><i class="bi bi-whatsapp"></i></a>
            </div>
            <p class="mb-0 text-white-50" style="font-size: 0.9rem;">Dhinie Lathifatu Wachidia © 2026. Universitas Dian Nuswantoro.</p>
        </div>
    </footer>
    <!-- Tombol Back To Top -->
    <button
        id= "backToTop"
        class= "btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3">

        <i class= "bi bi-arrow-up" title= "Back To Top"></i>
    </button>

    <!-- Script Bootstrap -->
    <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    integrity= "sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1Nw7RuBCsyN/o0j1pcV8Qyq46cDfL"
    crossorigin= "anonymous">
    </script>
    
    <!-- Script JavaScript -->
    <script type="text/javascript">
      function tampilwaktu(){
  const waktu = new Date();
  
  const tanggal = waktu.getDate();
const bulan = waktu.getMonth();
const tahun = waktu.getFullYear();
const jam = waktu.getHours();
const menit = waktu.getMinutes();
const detik = waktu.getSeconds();

const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
const jam_full = jam + ":" + menit + ":" + detik;

  document.getElementById("tanggal").innerHTML = tanggal_full;
  document.getElementById("jam").innerHTML = jam_full;
}

setInterval(tampilwaktu, 1000);
  </script>
  <script type="text/javascript"> 
  const backToTop = document.getElementById("backToTop");

  window.addEventListener("scroll", function (){
    if (window.scrollY > 300) {
        backToTop.classList.remove("d-none");
        backToTop.classList.add("d-block");
    } else {
        backToTop.classList.remove("d-block");
        backToTop.classList.add("d-none");
    }
  });

  backToTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
        </script>

        <script type="text/javascript">
            const darkModeButton = document.getElementById("darkModeButton");
            const lightModeButton = document.getElementById("lightModeButton");

            function setTheme(theme) {
                const isDarkMode = theme === "dark";
                document.body.classList.toggle("dark-mode", isDarkMode);
                localStorage.setItem("theme", theme);
                darkModeButton.setAttribute("aria-pressed", String(isDarkMode));
                lightModeButton.setAttribute("aria-pressed", String(!isDarkMode));
            }

            darkModeButton.addEventListener("click", function () {
                setTheme("dark");
            });

            lightModeButton.addEventListener("click", function () {
                setTheme("light");
            });

            setTheme(localStorage.getItem("theme") || "light");
        </script>
    </body>
</html>