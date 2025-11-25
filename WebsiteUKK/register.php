<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Hotel UKK</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-[#0f172a] via-[#1e1b4b] to-black text-white">

  <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl shadow-lg w-full max-w-md border border-white/20">
    <h2 class="text-2xl font-bold text-center mb-6 text-white">Daftar Akun Baru</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="bg-red-500/20 text-red-200 p-3 mb-4 rounded">
        <?= htmlspecialchars($_GET['error']); ?>
      </div>
    <?php elseif (isset($_GET['success'])): ?>
      <div class="bg-green-500/20 text-green-200 p-3 mb-4 rounded">
        <?= htmlspecialchars($_GET['success']); ?>
      </div>
    <?php endif; ?>

    <form action="register_process.php" method="POST">
      <div class="mb-4">
        <label class="block mb-1 text-sm">Username</label>
        <input type="text" name="username" class="w-full border border-white/20 bg-white/10 text-white px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
      </div>
      <div class="mb-4">
        <label class="block mb-1 text-sm">Password</label>
        <input type="password" name="password" class="w-full border border-white/20 bg-white/10 text-white px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
      </div>
      <button type="submit" class="w-full bg-indigo-500 text-white py-2 rounded-lg font-semibold hover:bg-indigo-600 transition">
        Daftar
      </button>
    </form>

    <p class="text-center mt-4 text-sm text-gray-300">
      Sudah punya akun? <a href="index.php" class="text-indigo-400 hover:underline">Login</a>
    </p>
  </div>

</body>
</html>
