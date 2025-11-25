<?php
session_start();
include "../config.php";

// cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ambil data user
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

// ambil data booking (berdasarkan username user)
$booking_sql = "SELECT * FROM bookings WHERE name = '".$user['username']."' ORDER BY checkin DESC";
$booking_result = $conn->query($booking_sql);

// ambil data invoice (join dengan booking)
$invoice_sql = "SELECT invoices.*, bookings.room, bookings.checkin, bookings.checkout
                FROM invoices 
                JOIN bookings ON invoices.booking_id = bookings.id
                WHERE bookings.name = '".$user['username']."' 
                ORDER BY invoices.created_at DESC";
$invoice_result = $conn->query($invoice_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #0f172a; color: #f8f9fa; font-family: Arial, sans-serif; }
    .profile-box { max-width: 1000px; margin: 50px auto; background: #1e293b; padding: 25px; border-radius: 15px; box-shadow: 0 8px 15px rgba(0,0,0,0.6); }
    h2 { color: #ffc107; margin-bottom: 20px; }
    .table { color: #fff; }
    .table thead { background: #374151; }
    .btn-edit { background: #ffc107; border: none; padding: 6px 12px; border-radius: 8px; font-weight: bold; transition: 0.3s; }
    .btn-edit:hover { background: #e6ac00; color: #000; }
  </style>
</head>
<body>
  <div class="profile-box">
    <h2>👤 Profil User</h2>
    <?php if ($user): ?>
      <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
      <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
      <p><strong>Password:</strong> ****** <a href="update_password.php" class="btn-edit">Ubah Password</a></p>
    <?php else: ?>
      <p class="text-danger">Data user tidak ditemukan.</p>
    <?php endif; ?>

    <hr>

    <h2>Riwayat Pesanan</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>Kamar</th>
          <th>Check-in</th>
          <th>Check-out</th>
          <th>Tamu</th>
          <th>Pembayaran</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($booking_result && $booking_result->num_rows > 0) {
            $no = 1;
            while($row = $booking_result->fetch_assoc()) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['room']}</td>
                        <td>{$row['checkin']}</td>
                        <td>{$row['checkout']}</td>
                        <td>{$row['guests']}</td>
                        <td>{$row['payment']}</td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='6' class='text-center'>Belum ada pesanan</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <hr>

    <h2>Invoice</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>No. Invoice</th>
          <th>Kamar</th>
          <th>Check-in</th>
          <th>Check-out</th>
          <th>Total</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($invoice_result && $invoice_result->num_rows > 0) {
            $no = 1;
            while($row = $invoice_result->fetch_assoc()) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['invoice_number']}</td>
                        <td>{$row['room']}</td>
                        <td>{$row['checkin']}</td>
                        <td>{$row['checkout']}</td>
                        <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                        <td>{$row['status']}</td>
                        <td>{$row['created_at']}</td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='8' class='text-center'>Belum ada invoice</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
