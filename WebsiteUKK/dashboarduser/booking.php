<?php
session_start();
include "../config.php";

$default_name = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '';

// Ambil data dari GET
$kamar     = $_GET['room'] ?? '';
$breakfast = $_GET['breakfast'] ?? '';
// Harga dari GET adalah harga dasar kamar (misalnya 1500000)
$price_base = (int)($_GET['price'] ?? 0); 
$extra_cost = 200000;

// Tentukan harga yang akan ditampilkan pertama kali di form
$current_total_price = $price_base;
$selected_breakfast = "Without BreakFast";

if ($breakfast === 'with') {
    $current_total_price += $extra_cost;
    $selected_breakfast = "With BreakFast";
}

// Konversi kode kamar ke nama lengkap
$room_name = 'Grand Deluxe Room';
if ($kamar == 'executive') {
    $room_name = 'Executive One-Bedroom Suite';
} elseif ($kamar == 'premier') {
    $room_name = 'Premier Room';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pastikan Anda juga mengambil nilai total_price yang dikirim dari form
    $name       = htmlspecialchars($_POST['name']);
    $email      = htmlspecialchars($_POST['email']);
    $phone      = htmlspecialchars($_POST['phone']);
    $checkin    = $_POST['checkin'];
    $checkout   = $_POST['checkout'];
    $guests     = $_POST['guests'];
    $room       = $_POST['room'];
    $payment    = $_POST['payment'];
    $total_paid = (int)($_POST['total_price'] ?? 0); // Ambil total harga yang dikirim dari form
    $breakfast_selected = htmlspecialchars($_POST['breakfast']); // Ambil pilihan breakfast

    // SQL INSERT untuk bookings
    $sql = "INSERT INTO bookings (name, email, phone, checkin, checkout, guests, room, breakfast, payment, status_payment) 
            VALUES ('$name','$email','$phone','$checkin','$checkout','$guests','$room','$breakfast_selected','$payment', 'pending')";

    if ($conn->query($sql) === TRUE) {
        $booking_id = $conn->insert_id;
        $invoice_number = "INV-" . date("Ymd") . "-" . str_pad($booking_id, 4, "0", STR_PAD_LEFT);

        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NULL";

        // SQL INSERT untuk invoices menggunakan total_paid dari form
        $invoice_sql = "INSERT INTO invoices (booking_id, user_id, invoice_number, total, status, created_at) 
                        VALUES ($booking_id, $user_id, '$invoice_number', $total_paid, 'pending', NOW())";
        $conn->query($invoice_sql);

        echo "<div style='font-family:Arial; padding:20px; background:#f0f0f0; color:#333; border-radius:10px; max-width: 500px; margin: 50px auto;'>
            <h2 style='color: #28a745;'>✅ Booking Berhasil!</h2>
            <p>Terima kasih, <strong>$name</strong> telah memesan.</p>
            <p>Email: $email</p>
            <p>Telepon: $phone</p>
            <p>Check-in: $checkin | Check-out: $checkout</p>
            <p>Jumlah Tamu: $guests</p>
            <p>Kamar: $room</p>
            <p>Breakfast: $breakfast_selected</p>
            <p>Metode Pembayaran: $payment</p>
            <hr style='border-top: 1px solid #ccc; margin-top: 15px; margin-bottom: 15px;'>
            <p><strong>No. Invoice:</strong> $invoice_number</p>
            <p><strong>Total:</strong> Rp " . number_format($total_paid, 0, ',', '.') . "</p>
            <p><strong>Status:</strong> pending</p>
            
            <a href='../dashboard/role/user.php' style='
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background-color: #ffc107; /* Kuning (Bootstrap warning) */
                color: #212529; /* Teks gelap */
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                transition: background-color 0.3s ease, transform 0.2s ease;
            ' onmouseover=\"this.style.backgroundColor='#e0a800'; this.style.transform='translateY(-2px)'\" onmouseout=\"this.style.backgroundColor='#ffc107'; this.style.transform='translateY(0)'\">
                🏠 Kembali ke Halaman Utama
            </a>
            </div>";
        exit;
    } else {
        echo "❌ Error: " . $sql . "<br>" . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* ... (CSS Anda tetap sama) ... */
    body {
      background: linear-gradient(135deg, #0f172a, #1e1b4b, #000);
      color: #f8f9fa;
      font-family: 'Roboto', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .booking-box {
      background: rgba(44,44,44,0.95);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
      width: 100%;
      max-width: 600px;
    }
    h2 {
      text-align: center;
      color: #ffc107;
      margin-bottom: 25px;
    }
    .btn-submit {
      background: #ffc107;
      color: #000;
      font-weight: 600;
      border-radius: 10px;
      padding: 10px 20px;
      width: 100%;
      transition: 0.3s;
    }
    .btn-submit:hover {
      background: #e6ac00;
      color: #fff;
      transform: scale(1.05);
    }
    /* Style untuk input harga readonly */
    .form-control-readonly {
      background-color: #3f3f3f !important; /* Warna latar belakang gelap untuk readonly */
      color: #ffc107 !important; /* Warna teks kuning/emas */
      font-weight: bold;
      font-size: 1.2rem;
      border: 1px solid #ffc107;
    }
  </style>
</head>
<body>
  <div class="booking-box">
    <h2>📝 Booking Form</h2>
    <form action="booking.php" method="POST" class="row g-3">
      <input type="hidden" id="basePrice" value="<?php echo $price_base; ?>">
      <input type="hidden" id="extraCost" value="<?php echo $extra_cost; ?>">
      <input type="hidden" name="total_price" id="hiddenTotalPrice" value="<?php echo $current_total_price; ?>">


      <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control form-control-static bg-secondary text-white border-0 shadow-sm" value="<?php echo $default_name; ?>" readonly required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="phone" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Jumlah Tamu</label>
        <input type="number" name="guests" class="form-control" min="1" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Check-in</label>
        <input type="date" name="checkin" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Check-out</label>
        <input type="date" name="checkout" class="form-control" required>
      </div>
      <div class="col-md-12">
        <label class="form-label">Pilih Kamar</label>
        <input type="text" name="room" class="form-control form-control-static bg-secondary text-white border-0 shadow-sm" value="<?php echo $room_name; ?>" readonly required>
      </div>
      
      <div class="col-md-6">
        <label class="form-label">Breakfast</label>
        <select name="breakfast" class="form-select" id="breakfastSelect" required>
          <option value="Without BreakFast" <?php echo ($selected_breakfast == 'Without BreakFast') ? 'selected' : ''; ?>>Without BreakFast</option>
          <option value="With BreakFast" <?php echo ($selected_breakfast == 'With BreakFast') ? 'selected' : ''; ?>>With BreakFast (+ Rp 200.000)</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Total Harga (Per Malam)</label>
        <input type="text" id="totalPriceDisplay" class="form-control form-control-readonly" value="Rp <?php echo number_format($current_total_price, 0, ',', '.'); ?>" readonly>
      </div>
      <div class="col-md-12">
        <label class="form-label">Metode Pembayaran</label>
        <select name="payment" class="form-select" required>
          <option value="Transfer Bank">Transfer Bank</option>
          <option value="Kartu Kredit">Kartu Kredit</option>
          <option value="E-Wallet">E-Wallet</option>
          <option value="Bayar di Tempat">Bayar di Tempat</option>
        </select>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn-submit">Konfirmasi Booking</button>
      </div>
    </form>
  </div>

  <script>
    // Fungsi untuk memformat angka ke Rupiah
    function formatRupiahDisplay(number) {
        return "Rp " + number.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', function() {
      const breakfastSelect = document.getElementById('breakfastSelect');
      const basePrice = parseInt(document.getElementById('basePrice').value);
      const extraCost = parseInt(document.getElementById('extraCost').value);
      const totalPriceDisplay = document.getElementById('totalPriceDisplay');
      const hiddenTotalPrice = document.getElementById('hiddenTotalPrice');

      function updateTotal() {
        let currentPrice = basePrice;
        
        // Cek apakah pilihan adalah "With BreakFast"
        if (breakfastSelect.value === 'With BreakFast') {
          currentPrice += extraCost;
        }

        // 1. Update Tampilan Readonly
        totalPriceDisplay.value = formatRupiahDisplay(currentPrice);
        
        // 2. Update Hidden Input (nilai yang akan dikirim ke POST)
        hiddenTotalPrice.value = currentPrice;
      }

      // Dengarkan perubahan pada dropdown Breakfast
      breakfastSelect.addEventListener('change', updateTotal);

      // Panggil sekali saat halaman dimuat untuk memastikan semua nilai sudah ter-update (walaupun sudah di set di PHP)
      updateTotal(); 
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>