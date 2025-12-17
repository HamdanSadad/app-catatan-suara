<?php
// pastikan session sudah aktif dari auth_check.php
$name   = $_SESSION['name'] ?? 'User';
$avatar = $_SESSION['avatar'] ?? null;
?>

<div class="sidebar">

    <!-- BRAND -->
    <div class="sidebar-header">
        <h4 class="fw-bold mb-0 text-white">Casu</h4>
        <small class="text-secondary">Catatan Suara</small>
    </div>

    <!-- USER INFO -->
    <div class="sidebar-user">
        <div class="d-flex align-items-center">
            <div class="user-avatar me-2">
                <?php if (!empty($avatar)): ?>
                    <img
                        src="data:image/png;base64,<?= $avatar ?>"
                        width="42"
                        height="42"
                        class="rounded-circle"
                        style="object-fit:cover;"
                        alt="Avatar">
                <?php else: ?>
                    <i class="bi bi-person-circle fs-3 text-light"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <small class="text-secondary">Halo,</small><br>
                <strong class="text-white"><?= htmlspecialchars($name); ?></strong>
            </div>
        </div>
    </div>

    <!-- MENU -->
    <div class="sidebar-menu">

        <small class="text-secondary d-block mb-2">MENU UTAMA</small>

        <a href="../dashboard.php" class="sidebar-link active">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="../app/voice.php" class="sidebar-link">
            <i class="bi bi-mic-fill"></i>
            <span>Voice Notes</span>
        </a>

        <a href="../app/notes.php" class="sidebar-link">
            <i class="bi bi-journal-text"></i>
            <span>Catatan Saya</span>
        </a>

        <small class="text-secondary d-block mt-4 mb-2">UTILITAS</small>

        <a href="../app/export.php" class="sidebar-link">
            <i class="bi bi-file-earmark-arrow-down"></i>
            <span>Export</span>
        </a>

        <a href="../app/settings.php" class="sidebar-link">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
        </a>

    </div>

    <!-- LOGOUT -->
    <div class="sidebar-footer">
        <a href="../logout.php" class="sidebar-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>

</div>