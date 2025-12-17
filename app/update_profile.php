<?php
require '../includes/auth_check.php';
require '../config/database.php';

$user_id = $_SESSION['user_id'];
$name = htmlspecialchars($_POST['name']);

$avatarData = null;

/* Jika user upload avatar */
if (!empty($_FILES['avatar']['tmp_name'])) {

    $allowed = ['image/jpeg', 'image/png'];
    if (in_array($_FILES['avatar']['type'], $allowed)) {
        $image = file_get_contents($_FILES['avatar']['tmp_name']);
        $avatarData = base64_encode($image);
    }
}

/* Update database */
if ($avatarData) {
    $stmt = $conn->prepare(
        "UPDATE users SET name=?, avatar=? WHERE id=?"
    );
    $stmt->bind_param("ssi", $name, $avatarData, $user_id);
} else {
    $stmt = $conn->prepare(
        "UPDATE users SET name=? WHERE id=?"
    );
    $stmt->bind_param("si", $name, $user_id);
}

$stmt->execute();

/* Update session */
$_SESSION['name'] = $name;
if ($avatarData) {
    $_SESSION['avatar'] = $avatarData;
}

header("Location: settings.php");
exit;
