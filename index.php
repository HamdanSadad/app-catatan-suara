<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Casu - Catatan Suara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<!-- ⬇️ PENTING: class landing-page -->

<body class="landing-page">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Casu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pencipta">Pencipta</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero d-flex align-items-center">
        <div class="overlay"></div>
        <div class="container text-center position-relative">
            <h1 class="fw-bold display-4">Casu</h1>
            <p class="lead mt-3">
                Solusi Modern untuk Mencatat Rapat dan Diskusi<br>
                Mengubah Suara Menjadi Catatan Digital yang Rapi
            </p>
            <a href="login.php" class="btn btn-primary btn-lg mt-4 px-4">
                <i class="bi bi-mic-fill me-2"></i> Mulai Catat
            </a>
        </div>
    </section>

    <!-- TENTANG CASU -->
    <section id="tentang" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 class="fw-bold mb-3">Apa itu Casu?</h2>
                    <p>
                        <strong>Casu (Catatan Suara)</strong> adalah aplikasi berbasis web yang dirancang
                        untuk membantu proses pencatatan secara cepat melalui suara.
                        Aplikasi ini sangat cocok digunakan dalam kegiatan rapat,
                        diskusi tim, maupun brainstorming ide.
                    </p>
                    <p>
                        Dengan Casu, pengguna tidak perlu lagi mencatat secara manual.
                        Cukup berbicara, dan sistem akan mengubah suara menjadi teks
                        yang dapat dirapikan serta disimpan secara aman.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <i class="bi bi-soundwave display-1 text-primary"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section id="fitur" class="bg-light py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Fitur Unggulan</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="bi bi-mic-fill fs-1 text-primary"></i>
                        <h5 class="mt-3">Voice to Text</h5>
                        <p>Mengubah suara pengguna menjadi teks secara otomatis.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="bi bi-pencil-square fs-1 text-primary"></i>
                        <h5 class="mt-3">Rapihkan Catatan</h5>
                        <p>Hasil transkripsi dapat diedit dan dirapikan sesuai kebutuhan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="bi bi-shield-lock fs-1 text-primary"></i>
                        <h5 class="mt-3">Aman & Tersimpan</h5>
                        <p>Catatan tersimpan dengan aman berdasarkan akun pengguna.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PENCIPTA -->
    <section id="pencipta" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Pencipta Aplikasi</h2>
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card shadow creator-card">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-4 text-center p-4">
                                <img src="assets/img/creator.jpg"
                                    class="img-fluid rounded-circle creator-img"
                                    alt="Creator">
                            </div>
                            <div class="col-md-8 p-4">
                                <h4 class="fw-bold">Hamdan</h4>
                                <p class="mb-1">Mahasiswa Informatika</p>
                                <p class="mb-1">Asal: Indonesia</p>
                                <p class="mb-1">Sedang menjalani Program PKL</p>
                                <p class="mb-1">Lokasi PKL: <strong>Trusmi Group</strong></p>
                                <p class="mt-3">
                                    Casu dikembangkan sebagai proyek PKL dengan tujuan
                                    memberikan solusi nyata dalam proses dokumentasi
                                    rapat dan diskusi di lingkungan kerja.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INFORMASI PENUTUP -->
    <section class="bg-dark text-light py-5">
        <div class="container text-center">
            <h3 class="fw-bold mb-3">Siap Meningkatkan Produktivitas?</h3>
            <p>
                Casu hadir sebagai solusi pencatatan modern yang praktis,
                efisien, dan mudah digunakan.
            </p>
            <a href="register.php" class="btn btn-primary btn-lg mt-3">
                Daftar & Mulai Sekarang
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center py-3 bg-black text-light">
        <small>© <?= date('Y'); ?> Casu — Catatan Suara Berbasis Web</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>