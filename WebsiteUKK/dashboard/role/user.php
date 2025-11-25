<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel FraLang</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
      color: #eee;
      background: linear-gradient(to bottom right, #0f172a, #1e1b4b, #000);
      scroll-behavior: smooth;
    }
    h1, h2, h3, h5 {
      font-family: 'Playfair Display', serif;
    }
    .text-facc15 {
        color: #facc15 !important; 
    }
    nav.navbar {
      background: rgba(15, 23, 42, 0.85);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    nav .navbar-brand {
      color: #facc15 !important;
    }
    nav .nav-link {
      font-weight: 500;
      color: #eee !important;
      transition: 0.3s;
    }
    nav .nav-link:hover {
      color: #facc15 !important;
    }
    nav .btn-outline-dark {
      color: #facc15;
      border-color: #facc15;
    }
    nav .btn-outline-dark:hover {
      background: #facc15;
      color: #000;
    }
    .welcome-section {
      background: linear-gradient(to right, rgba(250,204,21,0.1), rgba(99,102,241,0.1));
      padding: 80px 20px;
      border-radius: 0 0 40px 40px;
    }
    .welcome-section h2 {
      font-size: 2.5rem;
      color: #facc15;
    }
    .banner img {
      height: 500px;
      object-fit: cover;
      border-radius: 0 0 30px 30px;
      box-shadow: 0 8px 40px rgba(0,0,0,0.5);
    }
    .experience-card {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(8px);
      border-radius: 20px;
      transition: transform 0.3s, box-shadow 0.3s;
      border: 1px solid rgba(255,255,255,0.1);
    }
    .experience-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
    }
    .experience-card h5 {
      color: #facc15;
    }
    .detail-section {
      padding: 100px 0;
      min-height: 80vh;
      border-top: 1px solid rgba(255,255,255,0.1);
    }
    .experience-detail-item {
        scroll-margin-top: 100px;
        padding-top: 0 !important;
    }
    #roomCarousel img {
      height: 450px;
      object-fit: cover;
    }
    .carousel-caption {
      border-radius: 15px;
      backdrop-filter: blur(6px);
      background: rgba(0,0,0,0.6);
      color: #fff;
    }
    
    /* MODIFIKASI TOMBOL BIASA */
    .btn-outline-dark {
      border-radius: 30px;
      padding: 10px 25px; 
      font-weight: 600; 
      color: #facc15;
      border-color: #facc15;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(240, 200, 50, 0.2); 
    }
    .btn-outline-dark:hover {
      background-color: #facc15;
      color: #000;
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 8px 20px rgba(240, 200, 50, 0.4);
    }
    
    footer {
      background: #0a0a0a;
      color: #bbb;
      border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    /* MODIFIKASI TOMBOL SCROLL UP */
    #scrollUpBtn {
      display: none;
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 99;
      border: none;
      outline: none;
      background-color: #facc15; 
      color: #000;
      cursor: pointer;
      padding: 18px; 
      border-radius: 50%;
      font-size: 1.8rem; 
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.6); 
      transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
    }
    #scrollUpBtn:hover {
      background-color: #e6ac00;
      transform: scale(1.15) rotate(5deg);
      box-shadow: 0 10px 25px rgba(240, 200, 50, 0.5);
    }
    
    @media (max-width: 768px) {
      .banner img {
        height: 300px;
      }
      .welcome-section h2 {
        font-size: 1.8rem;
      }
      .carousel-caption {
        font-size: 0.9rem;
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold fs-4" href="#">Hotel FraLang</a>
      <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="material-icons">menu</span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav gap-3">
          <li class="nav-item"><a class="btn btn-outline-dark" href="#home">Home</a></li>
          <li class="nav-item"><a class="btn btn-outline-dark px-3" href="../../dashboarduser/book.php">Book Now</a></li>
          <li class="nav-item"><a class="btn btn-outline-dark" href="../../dashboarduser/profile.php">Profile</a></li>
          <li class="nav-item"><a class="btn btn-outline-dark" href="../../logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="welcome-section text-center">
    <h2>Welcome to <span class="fw-bold">Hotel FraLang</span></h2>
    <p class="lead mt-3 text-light" id="home">Nikmati pengalaman menginap terbaik dengan layanan premium dan kenyamanan maksimal.</p>
  </section>

  <section class="banner">
    <img src="../../img/bannerhoteluser.png" class="img-fluid w-100" alt="Hotel FraLang Banner">
  </section>

  <section class="py-5 text-center">
    <h3 class="mb-4 text-light">FRA EXPERIENCE</h3>
    <p class="mb-5 text-secondary">Nikmati pengalaman terbaik bersama kami dengan fasilitas modern dan layanan berkualitas tinggi.</p>
    
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="experience-card p-3 shadow-sm">
            <img src="../../img/Ballroom.png" class="img-fluid mb-3 rounded" alt="Ballroom">
            <h5 class="fw-bold">GRAND BALLROOM</h5>
            <p class="text-light">Ballroom megah dengan kapasitas hingga 4,000 tamu.</p>
            <a href="#ballroom-detail" class="btn btn-outline-dark">VIEW MORE</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="experience-card p-3 shadow-sm">
            <img src="../../img/WaterPark.png" class="img-fluid mb-3 rounded" alt="Waterpark">
            <h5 class="fw-bold">WATERPARK</h5>
            <p class="text-light">Taman bermain air seru untuk keluarga dan anak-anak.</p>
            <a href="#waterpark-detail" class="btn btn-outline-dark">VIEW MORE</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="experience-card p-3 shadow-sm">
            <img src="../../img/FraCafe.png" class="img-fluid mb-3 rounded" alt="Cafe">
            <h5 class="fw-bold">FRA CAFE</h5>
            <p class="text-light">Tempat nyaman untuk menikmati kopi, snack, dan dessert pilihan.</p>
            <a href="#cafe-detail" class="btn btn-outline-dark">VIEW MORE</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-dark text-center">
    <h3 class="mb-4 text-light" id="roomsuites" >ROOMS & SUITES</h3>

    <div class="container">
      <div id="roomCarousel" class="carousel slide shadow rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="../../img/bedroom 1.png" class="d-block w-100" alt="Executive One-Bedroom Suite">
            <div class="carousel-caption d-none d-md-block">
              <h5>Executive One-Bedroom Suite</h5>
              <p>Enduring sense of indulgence in sheer luxury.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="../../img/bedroom 2.png" class="d-block w-100" alt="Premier Room">
            <div class="carousel-caption d-none d-md-block">
              <h5>Premier Room</h5>
              <p>Sleep comfortably with your children in a more efficient space.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="../../img/Grand.png" class="d-block w-100" alt="Grand Deluxe Room">
            <div class="carousel-caption d-none d-md-block">
              <h5>Grand Deluxe Room</h5>
              <p>Spacious luxury with refined style and relaxing ambiance.</p>
            </div>
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
    
    <div class="mt-5">
        <a href="view_all_rooms.php" class="btn btn-outline-dark fs-5 py-2 px-5 shadow-lg">
            VIEW ALL ROOMS <span class="material-icons align-middle ms-1" style="font-size: 1.2rem;">arrow_forward</span>
        </a>
    </div>
  </section>
  
  <section>
    <h3 class="text-center mb-5 text-facc15 pt-5">DETAIL FASILITAS</h3>
    <div class="container-fluid p-0">
        
        <div id="ballroom-detail" class="experience-detail-item detail-section bg-secondary bg-opacity-10">
            <div class="container mt-5">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h4 class="text-facc15 fw-bold mb-4">GRAND BALLROOM</h4>
                        <p class="text-light lead">Pusat acara termegah di kota, dirancang untuk menampung konferensi, pernikahan, hingga konser besar.</p>
                        <p class="text-secondary">Ballroom kami dilengkapi dengan sistem pencahayaan dan suara terkini, serta tim profesional yang siap membantu Anda merencanakan acara hingga 4.000 tamu berdiri atau 2.500 tamu duduk. Sangat ideal untuk acara berskala internasional.</p>
                        <ul>
                            <li class="text-light">Kapasitas hingga 4.000 pax</li>
                            <li class="text-light">Teknologi Audio Visual State-of-the-Art</li>
                            <li class="text-light">Layanan Katering Eksklusif</li>
                        </ul>
                    </div>
                    <div class="col-md-5 mt-4 mt-md-0">
                        <img src="../../img/Ballroom.png" class="img-fluid rounded-3 shadow-lg" alt="Grand Ballroom Detail">
                    </div>
                </div>
            </div>
        </div>

        <div id="waterpark-detail" class="experience-detail-item detail-section">
            <div class="container mt-5">
                <div class="row align-items-center flex-row-reverse">
                    <div class="col-md-7">
                        <h4 class="text-facc15 fw-bold mb-4">WATERPARK Keluarga</h4>
                        <p class="text-light lead">Area rekreasi air terbesar, aman, dan penuh kesenangan untuk semua usia.</p>
                        <p class="text-secondary">Waterpark kami memiliki beberapa zona, mulai dari kolam renang anak-anak dengan seluncuran mini, kolam ombak, hingga kolam dewasa yang dilengkapi bar di tepi kolam. Pastikan keluarga Anda mendapatkan liburan yang tak terlupakan di sini.</p>
                        <ul>
                            <li class="text-light">Kolam Ombak dan Seluncuran Ekstrim</li>
                            <li class="text-light">Area Bermain Air Khusus Balita</li>
                            <li class="text-light">Loker dan Fasilitas Mandi Bersih</li>
                        </ul>
                    </div>
                    <div class="col-md-5 mt-4 mt-md-0">
                        <img src="../../img/WaterPark.png" class="img-fluid rounded-3 shadow-lg" alt="Waterpark Detail">
                    </div>
                </div>
            </div>
        </div>
        
        <div id="cafe-detail" class="experience-detail-item detail-section bg-secondary bg-opacity-10">
            <div class="container mt-5">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h4 class="text-facc15 fw-bold mb-4">FRA CAFE & LOUNGE</h4>
                        <p class="text-light lead">Suasana tenang, sempurna untuk *meeting* santai atau menikmati sore hari.</p>
                        <p class="text-secondary">Fra Cafe menyajikan *single origin coffee* terbaik, hidangan ringan, dan berbagai macam *pastry* buatan sendiri. Desain interior yang nyaman dan pencahayaan hangat menjadikannya tempat ideal untuk bersantai.</p>
                        <ul>
                            <li class="text-light">Wi-Fi Berkecepatan Tinggi</li>
                            <li class="text-light">Menu Kopi Eksklusif</li>
                            <li class="text-light">Tersedia Area Outdoor dan Indoor</li>
                        </ul>
                    </div>
                    <div class="col-md-5 mt-4 mt-md-0">
                        <img src="../../img/FraCafe.png" class="img-fluid rounded-3 shadow-lg" alt="Fra Cafe Detail">
                    </div>
                </div>
            </div>
        </div>

    </div>
  </section>

  <footer class="text-center py-4 mt-5">
    <p>&copy; 2025 Hotel FraLang. All rights reserved.</p>
    <p class="text-muted">Didesain untuk kenyamanan dan pengalaman menginap Anda.</p>
  </footer>

  <button onclick="scrollToTop()" id="scrollUpBtn" title="Kembali ke Atas">
    <span class="material-icons">arrow_upward</span>
  </button>

  <script>
    const mybutton = document.getElementById("scrollUpBtn");

    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
      if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        mybutton.style.display = "block";
      } else {
        mybutton.style.display = "none";
      }
    }

    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>