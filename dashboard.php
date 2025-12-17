<?php
require 'includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Casu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="dashboard-wrapper">

        <!-- SIDEBAR -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <h2 class="fw-bold mb-4">Dashboard</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5><i class="bi bi-mic-fill text-primary"></i> Voice Notes</h5>
                            <p>Mulai mencatat menggunakan suara.</p>
                            <a href="app/voice.php" class="btn btn-primary btn-sm">Mulai</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5><i class="bi bi-journal-text text-success"></i> Catatan Saya</h5>
                            <p>Lihat dan kelola catatan.</p>
                            <a href="app/notes.php" class="btn btn-success btn-sm">Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5><i class="bi bi-file-earmark-arrow-down text-warning"></i> Export</h5>
                            <p>Unduh catatan dalam bentuk file.</p>
                            <a href="app/export.php" class="btn btn-warning btn-sm">Export</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <h5>Halo, <?= $_SESSION['name']; ?> 👋</h5>
                <p>Selamat datang di <strong>Casu</strong>. Gunakan sidebar untuk mulai mencatat.</p>
            </div>
        </div>

    </div>

</body>

</html>