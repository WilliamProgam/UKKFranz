<?php
// ... proses insert booking
$booking_sql = "INSERT INTO bookings (name, room, checkin, checkout, guests, payment) 
                VALUES ('$name', '$room', '$checkin', '$checkout', '$guests', '$payment')";
if ($conn->query($booking_sql) === TRUE) {
    $booking_id = $conn->insert_id; // ambil ID booking terakhir

    // generate nomor invoice (misalnya INV-20250924-0001)
    $invoice_number = "INV-" . date("Ymd") . "-" . str_pad($booking_id, 4, "0", STR_PAD_LEFT);

    // hitung total (sementara misalnya harga fix, bisa disesuaikan ambil dari tabel rooms)
    $total = 500000; 

    // insert invoice
    $invoice_sql = "INSERT INTO invoices (booking_id, invoice_number, total, status) 
                    VALUES ('$booking_id', '$invoice_number', '$total', 'pending')";
    $conn->query($invoice_sql);
}
?>
