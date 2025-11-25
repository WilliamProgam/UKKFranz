<?php
include "../config.php";

$query = "
SELECT 
    r.id,
    r.name,
    r.type,
    r.price,
    r.stock,
    (
        r.stock - (
            SELECT COUNT(*) FROM bookings b 
            WHERE b.room = r.name
        )
    ) AS available
FROM rooms r
";


$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Cek Data Kamar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #1e1b4b; color:white; font-family: 'Poppins', sans-serif; }
    .table thead { background:#4a42e5; color:white; }
    .btn-add { background:#ffcb05; font-weight:600; }
  </style>
</head>
<body class="p-4">

<div class="d-flex justify-content-between mb-4">
  <h2>Cek Data Kamar</h2>
  <a href="tambah_kamar.php" class="btn btn-add">+ Tambah Kamar</a>
</div>

<table class="table table-bordered table-dark text-center align-middle">
  <thead>
    <tr>
      <th>Nama Kamar</th>
      <th>Tipe</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
  </thead>
 <tbody>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['name'] ?></td>
  <td><?= $row['type'] ?></td>
  <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
<td><?= $row['available'] ?> / <?= $row['stock'] ?> kamar tersedia</td>

  <td>
    <a href="edit_kamar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="hapus_kamar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
  </td>
</tr>
<?php } ?>
</tbody>
</table>

<div class="text-center mt-3">
  <button class="btn btn-warning" onclick="history.back()">← Kembali</button>
</div>

</body>
</html>
