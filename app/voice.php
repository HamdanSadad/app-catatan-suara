<?php
require '../includes/auth_check.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Voice Notes - Casu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <div class="main-content">
            <h3 class="fw-bold mb-4">Voice Notes</h3>

            <div class="card shadow-sm p-4">
                <div class="text-center mb-4">
                    <button id="micBtn" class="btn btn-danger btn-lg rounded-circle px-4 py-3">
                        <i class="bi bi-mic-fill fs-3"></i>
                    </button>
                    <p class="mt-2" id="status">Klik mic untuk mulai merekam</p>
                </div>

                <textarea id="result"
                    class="form-control"
                    rows="8"
                    placeholder="Hasil suara akan muncul di sini..."></textarea>

                <div class="mt-3 text-end">
                    <button class="btn btn-primary" disabled>
                        Simpan Catatan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/voice.js"></script>
</body>

</html>