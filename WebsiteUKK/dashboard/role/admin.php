<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Hotel UKK</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-[#0f172a] via-[#1e1b4b] to-black min-h-screen text-white">

  <!-- Navbar -->
  <header class="flex items-center justify-between px-6 py-4 bg-white/10 backdrop-blur-md border-b border-white/20">
    <h1 class="text-lg font-bold">Hotel FraLang</h1>
    <div class="flex items-center gap-4">
    <div id="avatar" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-sm font-bold"></div>
        
    </div>
  </header>

  <!-- Konten -->
  <main class="p-6 space-y-8">

    <!-- Welcome -->
    <section>
      <h2 class="text-xl">Hello, <span class="font-bold text-indigo-400">Admin Franz</span></h2>
    </section>

    <!-- Tombol utama -->
    <section class="grid grid-cols-2 gap-4">
      <a href="#" class="bg-white/10 border border-white/20 rounded-lg py-3 text-center font-semibold hover:bg-indigo-600 transition">Info Akun</a>
      <a href="../../dashboardadmin/listuser.php" class="bg-white/10 border border-white/20 rounded-lg py-3 text-center font-semibold hover:bg-indigo-600 transition">List User</a>
      <a href="../../dashboardadmin/listkamar.php" class="bg-white/10 border border-white/20 rounded-lg py-3 text-center font-semibold hover:bg-indigo-600 transition">Cek Data Kamar</a>
      <a href="#" class="bg-white/10 border border-white/20 rounded-lg py-3 text-center font-semibold hover:bg-indigo-600 transition">Laporan Hotel</a>
    </section>

    <!-- Statistik Hotel -->
    <section>
      <div class="flex justify-between items-center mb-3">
        <h3 class="text-lg font-semibold">Statistik Hotel</h3>
        <a href="#" class="text-sm text-indigo-400 hover:underline">See all</a>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="bg-white/10 rounded-lg p-4 border border-white/20">
          <div class="h-24 flex items-center justify-center text-gray-300">[Chart]</div>
          <p class="text-center mt-2 text-sm">Total Booking Hari Ini</p>
        </div>
        <div class="bg-white/10 rounded-lg p-4 border border-white/20">
          <div class="h-24 flex items-center justify-center text-gray-300">[Chart]</div>
          <p class="text-center mt-2 text-sm">Total Kamar Kosong</p>
        </div>
      </div>
    </section>

    <!-- Data Hotel -->
    <section>
      <div class="flex justify-between items-center mb-3">
        <h3 class="text-lg font-semibold">Data Hotel</h3>
        <div class="space-x-3 text-sm">
          <a href="#" class="text-indigo-400 hover:underline">Edit</a>
          <a href="#" class="text-indigo-400 hover:underline">Browsing history</a>
        </div>
      </div>
      <div class="grid grid-cols-3 gap-4">
        <div class="bg-white/10 rounded-lg p-4 border border-white/20">
          <div class="h-24 flex items-center justify-center text-gray-300">[Icon]</div>
          <p class="text-center mt-2 text-sm">Persetujuan Booking</p>
        </div>
        <div class="bg-white/10 rounded-lg p-4 border border-white/20">
          <div class="h-24 flex items-center justify-center text-gray-300">[Icon]</div>
          <p class="text-center mt-2 text-sm">Transaksi Hari Ini</p>
        </div>
        <div class="bg-white/10 rounded-lg p-4 border border-white/20">
          <div class="h-24 flex items-center justify-center text-gray-300">[Icon]</div>
          <p class="text-center mt-2 text-sm">Laporan Bulanan</p>
        </div>
      </div>
    </section>

  </main>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
  <script>
  const adminName = "Admin Franz";

  const initials = adminName.split(" ")
    .map(word => word[0])
    .join("")
    .substring(0, 2)
    .toUpperCase();

  document.getElementById("avatar").textContent = initials;
</script>
</body>
</html>
