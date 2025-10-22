<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portofolio-Margaretha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<!-- INI NAVBAR -->
<header class="navbar fixed-top shadow-sm">
  <div class="container-fluid d-flex justify-content-between align-items-center px-4">
    
    <!-- biar logo di kiri -->
    <div class="logo d-flex align-items-center">
      <img src="assets\img\foto5.png" alt="Logo Margaretha" class="logo-img">
      <span class="logo-text m1-2">Margaretha's</span>
    </div>

    <!--biar navlinks nya dikanan -->
    <div class="nav-right d-flex align-items-center">
      <nav class="menu d-none d-md-flex">
        <a href="#home" class="active">Home</a>
        <a href="#about">About</a>
        <a href="#portfolio">Portofolio</a>
        <a href="#contact">Contact</a>
      </nav>
    </div>
  </div>
</header>


<!-- INI HERO -->
<section id="home" class="hero-section d-flex align-items-center justify-content-center text-center">
  <div class="overlay"></div>
  <div class="content text-white">
  <h1 style="color:white; font-size:3rem; font-weight:bold; position:relative; z-index:2;">
  Hi, Margaretha Hemasputri</h1>
    <p class="lead mb-4">Saya merupakan Mahasiswi Politeknik ATMI Surakarta</p>
    <a href="#portfolio" class="btn btn-portfolio mr-2">Lihat Portofolio</a>

    <a href="#about" class="btn btn-portfolio mr-2">About Me</a>
  </div>
</section>


<!-- INI ABOUT ME -->
<section id="about" class="section bg-ivory">
  <div class="container py-5">
    <h2 class="text-center mb-5 text-navy fw-bold">About Me</h2>
    <div class="row align-items-center justify-content-center">
      
      <!-- Foto Profil -->
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img src="assets/img/aku.jpeg" alt="Foto Profil" class="profile-img shadow-lg mb-3">
      </div>

      <!-- Biodata -->
      <div class="col-md-7">
        <div class="about-card p-4 rounded shadow-sm bg-white">
          <p><strong>Nama :</strong> Margaretha Hemasputri Wahyuningsih</p>
          <p><strong>Tempat, Tanggal Lahir :</strong> Sukoharjo, 25 November 2004</p>
          <p><strong>Umur :</strong> 20 Tahun</p>
          <p><strong>Alamat :</strong> Jln. Tamtaman V Baluwarti, Surakarta</p>
          <p><strong>Telepon :</strong> +62 895-3632-70444</p>
        </div>
      </div>
    </div>


    <!-- GRAFIK CHART.JS -->
<div class="row mt-5">
  <div class="col-12 text-center">
    <h3 class="text-navy mb-4">My Skill Chart</h3>
    <canvas id="skillsChart" width="400" height="200"></canvas>
  </div>
</div>
</div>
</section>

<!-- ANIMASI GRAFIK -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('skillsChart').getContext('2d');
let chart;

// Untuk ambil & update data chart
function updateChart() {
  fetch('skills_data.php')
    .then(res => res.json())
    .then(data => {
      if (!chart) {
        chart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: data.skill,
            datasets: [{
              label: 'Skill (%)',
              data: data.persen,
              backgroundColor: '#001f3f'
            }]
          },
          options: { scales: { y: { beginAtZero: true, max: 100 } } }
        });
      } else {
        // Update 
        chart.data.labels = data.skill;
        chart.data.datasets[0].data = data.persen;
        chart.update();
      }
    });
}

updateChart();
setInterval(updateChart, 5000);
</script>


  <!-- INI PORTOFOLIO -->
  <section id="portfolio" class="section portfolio-section text-white">
  <div class="overlay-dark"></div>
  <div class="container position-relative">
    <h2 class="text-center mb-5 text-ivory">Portofolio</h2>
    <div class="row" id="portfolio-container"></div>
  </div>
</section>

<script>
// Ambil data portofolio dari database
fetch('portofolio_data.php')
  .then(response => response.json())
  .then(data => {
    const container = document.getElementById('portfolio-container');
    container.innerHTML = data.map(item => `
      <div class="col-md-4 mb-4">
        <div class="card glass-card">
          <img src="${item.gambar}" class="card-img-top" alt="${item.judul}">
          <div class="card-body">
            <h5>${item.judul}</h5>
            <p>${item.deskripsi}</p>
          </div>
        </div>
      </div>
    `).join('');
  });
</script>


<!-- BAGIAN CONTACT  -->
<section id="contact" class="section text-center bg-ivory py-5">
  <div class="container">
    <h2 class="mb-4 text-navy">Contact Me</h2>
    <p class="mb-4">Silakan kirim pesan Anda melalui form berikut.</p>

    <!-- INPUT PESAN -->
    <form action="send_message.php" method="POST" class="mx-auto text-left" style="max-width: 600px;">
      <div class="form-group">
        <label for="name"><strong>Name</strong></label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Masukkan nama Anda" required>
      </div>

      <div class="form-group">
        <label for="email"><strong>Email</strong></label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email Anda" required>
      </div>

      <div class="form-group">
        <label for="message"><strong>Message</strong></label>
        <textarea name="message" id="message" rows="4" class="form-control" placeholder="Tulis pesan Anda..." required></textarea>
      </div>


      <button type="submit" class="btn mt-3 px-4 py-2 font-weight-bold text-white"
        style="background-color:#001f3f; border:none; border-radius:25px;">
        Kirim Pesan
      </button>
    </form>


    <div class="mt-5">
      <h5 class="text-navy mb-3">Atau hubungi saya langsung melalui :</h5>

      <p>
        <img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/whatsapp.svg" alt="WhatsApp" 
             width="22" style="vertical-align:middle; margin-right:8px;">
        <a href="https://wa.me/62895363270444" target="_blank" style="color:#001f3f; text-decoration:none;">
          +62 895-3632-70444
        </a>
      </p>

      <p>
        <img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/instagram.svg" alt="Instagram"
             width="22" style="vertical-align:middle; margin-right:8px;">
        <a href="https://instagram.com/margarethah_" target="_blank" style="color:#001f3f; text-decoration:none;">
          @margarethah_
        </a>
      </p>
    </div>
  </div>
</section>




<!-- FOOTER -->
<footer class="footer text-center py-3">
  <p>© 2025 Margaretha Hemasputri | Semua Hak Dilindungi</p>
</footer>

<!-- 1. Panggil library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- 2. Panggil file JS -->
<script src="assets/js/style.js"></script>
</body>
</html>




