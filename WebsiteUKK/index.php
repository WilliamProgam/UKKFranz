<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Hotel FraLang</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-indigo-900 to-black">

  <div class="w-full max-w-md bg-white/10 backdrop-blur-lg shadow-2xl rounded-2xl p-8 border border-white/20">
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-center text-white mb-6">
      Login <span class="text-yellow-400">Hotel FraLang</span>
    </h2>

    <!-- Notifikasi Error -->
    <?php if (isset($_GET['error'])): ?>
      <div class="bg-red-100 text-red-700 p-3 mb-4 rounded-lg shadow">
        <?= htmlspecialchars($_GET['error']); ?>  
      </div>
    <?php endif; ?>

<form action="login.php" method="POST" onsubmit="return validateForm()" class="space-y-5">
  <div>
    <label class="block text-gray-200 font-medium mb-1">Username</label>
    <input type="text" name="username" id="username"
           class="w-full border border-gray-300/30 px-4 py-2 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none bg-white/20 text-white placeholder-gray-300"
           placeholder="Masukkan Username Anda" required>
  </div>

  <div>
    <label class="block text-gray-200 font-medium mb-1">Password</label>
    <input type="password" name="password" id="password"
           class="w-full border border-gray-300/30 px-4 py-2 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none bg-white/20 text-white placeholder-gray-300"
           placeholder="Masukkan Password Anda" required>
  </div>

  <button type="submit"
          class="w-full bg-gradient-to-r from-yellow-500 to-yellow-400 text-black font-semibold py-2.5 rounded-lg shadow-lg hover:opacity-90 transition">
    Login
  </button>
</form>


    <!-- Tambah link daftar -->
    <p class="text-center mt-6 text-gray-300">
      Belum punya akun? 
      <a href="register.php" class="text-yellow-400 font-semibold hover:underline">Daftar di sini</a>
    </p>
  </div>

  <script>
    function validateForm() {
      const username = document.getElementById("username").value.trim();
      const password = document.getElementById("password").value.trim();
      const role = document.getElementById("role").value;

      if (!username || !password || !role) {
        alert("Semua kolom wajib diisi!");
        return false;
      }
      return true;
    }
  </script>

</body>
</html>
