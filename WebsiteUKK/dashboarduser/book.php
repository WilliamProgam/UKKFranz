<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Sekarang - Hotel FraLang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #ffc107;
      --dark-bg: #0f172a;
      --card-bg: #1a2233;
      --text-color: #f8f9fa;
    }
    body {
      font-family: 'Poppins', sans-serif;
      color: var(--text-color);
      background: linear-gradient(135deg, var(--dark-bg), #1e1b4b, #000);
      min-height: 100vh;
    }
    h2 { font-weight: 700; color: var(--primary-color); letter-spacing: 1px; }
    h4 { color: var(--primary-color); font-weight: 600; margin-bottom: 5px; }
    .room-card {
      background: var(--card-bg);
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
      margin-bottom: 40px;
      transition: transform 0.4s ease, box-shadow 0.4s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .room-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.7); }
    .room-card img {
      width: 100%; height: 250px; object-fit: cover;
      border-top-left-radius: 20px; border-bottom-left-radius: 20px;
    }
    .room-body { padding: 30px; }
    .price-display {
      font-size: 1.8rem; font-weight: 700; color: var(--primary-color);
      margin-top: 15px; display: block;
    }
    .btn-book {
      background: var(--primary-color); color: #000; font-weight: 700;
      border-radius: 10px; padding: 10px 30px; transition: all 0.3s ease;
      border: none;
      box-shadow: 0 4px 10px rgba(255, 193, 7, 0.4);
    }
    .btn-book:hover { background: #e6ac00; color: #fff; transform: scale(1.05); }
    .facility span {
      background-color: rgba(255, 255, 255, 0.1);
      padding: 5px 10px;
      border-radius: 5px;
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .breakfast-options {
      display: flex;
      background: rgba(0, 0, 0, 0.3);
      border-radius: 10px;
      padding: 5px;
      margin-bottom: 15px;
    }
    .breakfast-options label {
      flex: 1;
      text-align: center;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.2s ease;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.7);
      border: 2px solid transparent;
    }
    .breakfast-options input[type="radio"] { display: none; }
    .breakfast-options input[type="radio"]:checked + label {
      background: var(--primary-color);
      color: #000;
      border-color: #fff;
      box-shadow: 0 3px 10px rgba(255, 193, 7, 0.5);
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <h2 class="text-center mb-5"> Pilih Kamar Anda </h2>

    <form method="GET" action="booking.php" id="form1">
      <input type="hidden" name="room" value="executive">
      <input type="hidden" name="price" id="hiddenPrice1" value="1500000"> <div class="room-card row g-0">
        <div class="col-md-5"><img src="../img/bedroom 1.png" alt="Executive One-Bedroom Suite"></div>
        <div class="col-md-7 room-body">
          <h4 class="mb-0">Executive One-Bedroom Suite</h4>
          <p class="text-secondary small">Enduring sense of indulgence in sheer luxury.</p>

          <div class="d-flex flex-wrap gap-2 my-3 facility">
            <span>🚭 Bebas Asap Rokok</span>
            <span>📶 WiFi Gratis</span>
            <span>🚿 Shower</span>
            <span>🪑 Area Tempat Duduk</span>
            <span>❄️ AC</span>
          </div>

          <div class="breakfast-options" id="options1">
            <input type="radio" name="breakfast" id="b1_without" value="without" checked>
            <label for="b1_without">Without Breakfast</label>

            <input type="radio" name="breakfast" id="b1_with" value="with">
            <label for="b1_with">With Breakfast <span class="badge bg-dark ms-1">+Rp 200K</span></label>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
              <span class="text-light small">Harga Mulai:</span>
              <span class="price-display" id="price1">Rp 1,500,000 <small class="text-light small">/ night</small></span>
            </div>
            <button type="submit" class="btn btn-book">Pesan Sekarang</button>
          </div>
        </div>
      </div>
    </form>
    
    <form method="GET" action="booking.php" id="form2">
      <input type="hidden" name="room" value="premier">
      <input type="hidden" name="price" id="hiddenPrice2" value="1800000"> <div class="room-card row g-0">
        <div class="col-md-5"><img src="../img/bedroom 2.png" alt="Premier Room"></div>
        <div class="col-md-7 room-body">
          <h4 class="mb-0">Premier Room</h4>
          <p class="text-secondary small">Sleep comfortably with your children in a more efficient space.</p>

          <div class="d-flex flex-wrap gap-2 my-3 facility">
            <span>🚭 Bebas Asap Rokok</span>
            <span>📶 WiFi Gratis</span>
            <span>🚿 Shower</span>
            <span>🪑 Area Tempat Duduk</span>
            <span>❄️ AC</span>
            <span>🛏️ King Bed</span>
            <span>📺 Smart TV</span>
            <span>🌅 Balcony</span>
          </div>

          <div class="breakfast-options" id="options2">
            <input type="radio" name="breakfast" id="b2_without" value="without" checked>
            <label for="b2_without">Without Breakfast</label>

            <input type="radio" name="breakfast" id="b2_with" value="with">
            <label for="b2_with">With Breakfast <span class="badge bg-dark ms-1">+Rp 200K</span></label>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
              <span class="text-light small">Harga Mulai:</span>
              <span class="price-display" id="price2">Rp 1,800,000 <small class="text-light small">/ night</small></span>
            </div>
            <button type="submit" class="btn btn-book">Pesan Sekarang</button>
          </div>
        </div>
      </div>
    </form>

    <form method="GET" action="booking.php" id="form3">
      <input type="hidden" name="room" value="grand-deluxe">
      <input type="hidden" name="price" id="hiddenPrice3" value="2500000"> <div class="room-card row g-0">
        <div class="col-md-5"><img src="../img/Grand.png" alt="Grand Deluxe Room"></div>
        <div class="col-md-7 room-body">
          <h4 class="mb-0">Grand Deluxe Room</h4>
          <p class="text-secondary small">Spacious luxury with refined style and relaxing ambiance.</p>

          <div class="d-flex flex-wrap gap-2 my-3 facility">
            <span>🚭 Bebas Asap Rokok</span>
            <span>📶 WiFi Gratis</span>
            <span>🚿 Shower</span>
            <span>❄️ AC</span>
            <span>🛏️ King Bed</span>
            <span>📺 Smart TV + Netflix</span>
            <span>🌅 City Skyline View</span>
            <span>🛁 Private Jacuzzi</span>
            <span>🥂 Welcome Drink</span>
          </div>

          <div class="breakfast-options" id="options3">
            <input type="radio" name="breakfast" id="b3_without" value="without" checked>
            <label for="b3_without">Without Breakfast</label>

            <input type="radio" name="breakfast" id="b3_with" value="with">
            <label for="b3_with">With Breakfast <span class="badge bg-dark ms-1">+Rp 200K</span></label>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
              <span class="text-light small">Harga Mulai:</span>
              <span class="price-display" id="price3">Rp 2,500,000 <small class="text-light small">/ night</small></span>
            </div>
            <button type="submit" class="btn btn-book">Pesan Sekarang</button>
          </div>
        </div>
      </div>
    </form>

  </div>

  <script>
    const extra = 200000;

    // Fungsi untuk memformat angka ke Rupiah untuk ditampilkan
    function formatRupiahDisplay(number) {
        return number.toLocaleString('id-ID');
    }
    
    // Fungsi untuk memperbarui harga di tampilan DAN di hidden input
    function setupPriceUpdate(formId, priceId, hiddenPriceId, basePrice) {
      const form = document.getElementById(formId);
      const priceEl = document.getElementById(priceId);
      const hiddenPriceEl = document.getElementById(hiddenPriceId); // Hidden input
      
      const radioWith = form.querySelector('input[value="with"]');
      const radioWithout = form.querySelector('input[value="without"]');

      const updatePrice = (value) => {
        let newPrice = basePrice;
        
        // 1. Update Tampilan
        const priceText = `Rp ${formatRupiahDisplay(newPrice)} <small class="text-light small">/ night</small>`;
        priceEl.innerHTML = priceText;
        
        // 2. Update Hidden Input (nilai yang akan dikirim)
        hiddenPriceEl.value = newPrice;
      };

      // Pastikan harga awal disetel
      updatePrice(form.querySelector('input[name="breakfast"]:checked').value);

      if (radioWith) {
        radioWith.addEventListener('change', () => updatePrice('with'));
      }
      if (radioWithout) {
        radioWithout.addEventListener('change', () => updatePrice('without'));
      }
    }

    // Panggil fungsi setup untuk setiap kamar
    setupPriceUpdate('form1', 'price1', 'hiddenPrice1', 1500000);
    setupPriceUpdate('form2', 'price2', 'hiddenPrice2', 1800000);
    setupPriceUpdate('form3', 'price3', 'hiddenPrice3', 2500000);
    
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>