<?php
session_start();
include "../config.php";

// === HAPUS USER ===
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: listuser.php");
    exit;
}

// === TAMBAH USER ===
if (isset($_POST['add'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $sql  = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);
    mysqli_stmt_execute($stmt);

    header("Location: listuser.php");
    exit;
}

// === UPDATE USER ===
if (isset($_POST['update'])) {
    $id       = intval($_POST['id']);
    $username = $_POST['username'];
    $role     = $_POST['role'];
    $password = !empty($_POST['password']) ? $_POST['password'] : null;

    if ($password) {
        $sql  = "UPDATE users SET username=?, password=?, role=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $username, $password, $role, $id);
    } else {
        $sql  = "UPDATE users SET username=?, role=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $username, $role, $id);
    }
    mysqli_stmt_execute($stmt);

    header("Location: listuser.php");
    exit;
}

// === AMBIL SEMUA USER ===
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>List User & Resepsionis</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-indigo-700 min-h-screen flex flex-col">

  <!-- HEADER -->
  <header class="p-4 bg-indigo-950/60 backdrop-blur-md shadow-md flex items-center justify-between">
    <h1 class="text-xl font-bold">Hotel FraLang</h1>
    <a href="dashboard.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-white font-semibold">Kembali</a>
  </header>

  <!-- CONTENT -->
  <main class="flex-grow p-6 flex flex-col items-center">
    <div class="bg-white/10 backdrop-blur-md rounded-2xl shadow-lg p-6 w-full max-w-5xl">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-white">📋 Daftar User & Resepsionis</h2>
        <button onclick="document.getElementById('addModal').classList.remove('hidden')" 
                class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg font-semibold">
          + Tambah User
        </button>
      </div>

      <!-- TABLE RESPONSIVE -->
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left text-gray-200">
          <thead class="bg-indigo-800 text-white">
            <tr>
              <th class="px-4 py-2">ID</th>
              <th class="px-4 py-2">Username</th>
              <th class="px-4 py-2">Password</th>
              <th class="px-4 py-2">Role</th>
              <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-600">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr class="hover:bg-indigo-700/40">
                <td class="px-4 py-2"><?= $row['id'] ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['username']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['password']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['role']) ?></td>
                <td class="px-4 py-2 flex justify-center gap-2">
                  <button onclick="editUser(<?= $row['id'] ?>, '<?= $row['username'] ?>', '<?= $row['password'] ?>', '<?= $row['role'] ?>')" 
                          class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded-lg">✏ Edit</button>
                  <a href="?delete=<?= $row['id'] ?>" 
                     onclick="return confirm('Yakin mau hapus user ini?')" 
                     class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg">🗑 Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- MODAL TAMBAH -->
  <div id="addModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-96">
      <h3 class="text-lg font-bold mb-4">Tambah User</h3>
      <form method="POST">
        <input type="hidden" name="add" value="1">
        <div class="mb-3">
          <label class="block">Username</label>
          <input type="text" name="username" required class="w-full border px-3 py-2 rounded">
        </div>
        <div class="mb-3">
          <label class="block">Password</label>
          <input type="text" name="password" required class="w-full border px-3 py-2 rounded">
        </div>
        <div class="mb-3">
          <label class="block">Role</label>
          <select name="role" class="w-full border px-3 py-2 rounded">
            <option value="admin">Admin</option>
            <option value="resepsionis">Resepsionis</option>
            <option value="user">User</option>
          </select>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2 rounded bg-gray-300">Batal</button>
          <button type="submit" class="px-4 py-2 rounded bg-green-500 text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT -->
  <div id="editModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-96">
      <h3 class="text-lg font-bold mb-4">Edit User</h3>
      <form method="POST">
        <input type="hidden" name="update" value="1">
        <input type="hidden" name="id" id="edit_id">
        <div class="mb-3">
          <label class="block">Username</label>
          <input type="text" name="username" id="edit_username" required class="w-full border px-3 py-2 rounded">
        </div>
        <div class="mb-3">
          <label class="block">Password (kosongkan jika tidak diubah)</label>
          <input type="text" name="password" id="edit_password" class="w-full border px-3 py-2 rounded">
        </div>
        <div class="mb-3">
          <label class="block">Role</label>
          <select name="role" id="edit_role" class="w-full border px-3 py-2 rounded">
            <option value="admin">Admin</option>
            <option value="resepsionis">Resepsionis</option>
            <option value="user">User</option>
          </select>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 rounded bg-gray-300">Batal</button>
          <button type="submit" class="px-4 py-2 rounded bg-yellow-500 text-white">Update</button>
        </div>
      </form>
    </div>
  </div>

  <!-- SCRIPT -->
  <script>
    function editUser(id, username, password, role) {
      document.getElementById('edit_id').value = id;
      document.getElementById('edit_username').value = username;
      document.getElementById('edit_password').value = password;
      document.getElementById('edit_role').value = role;
      document.getElementById('editModal').classList.remove('hidden');
    }
  </script>
</body>
</html>
