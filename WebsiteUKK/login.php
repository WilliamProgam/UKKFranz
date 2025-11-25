<?php
include 'config.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "<script>alert('Username dan Password wajib diisi!'); window.history.back();</script>";
    exit;
}

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    session_start();
    $row = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    if (strtolower($row['role']) == 'admin') {
        header("Location: dashboard/role/admin.php");
    } elseif (strtolower($row['role']) == 'resepsionis') {
        header("Location: dashboard/role/resepsionis.php");
    } else {
        header("Location: dashboard/role/user.php");
    }
    exit;
} else {
    echo "<script>alert('Login gagal! Username atau password salah.'); window.history.back();</script>";
}
?>
