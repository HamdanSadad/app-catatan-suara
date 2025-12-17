<?php
require '../includes/auth_check.php';
require '../config/database.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email, avatar FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun - Casu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <div class="main-content">
            <h3 class="fw-bold mb-4">Pengaturan Akun</h3>

            <div class="card shadow-sm p-4" style="max-width:600px;">
                <form action="update_profile.php" method="POST" enctype="multipart/form-data">

                    <!-- Avatar -->
                    <div class="mb-4 text-center">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="data:image/png;base64,<?= $user['avatar']; ?>"
                                class="rounded-circle mb-3"
                                width="110" height="110"
                                style="object-fit:cover;">
                        <?php else: ?>
                            <i class="bi bi-person-circle fs-1 mb-3"></i>
                        <?php endif; ?>

                        <input type="file" name="avatar" class="form-control" accept="image/*">
                        <small class="text-muted">Format JPG/PNG, ukuran kecil</small>
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                            value="<?= htmlspecialchars($user['email']); ?>" disabled>
                    </div>

                    <button class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>