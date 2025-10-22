<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portfolio | Laurensius Danny</title>

  <!-- BOOTSTRAP & ICON -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- STYLE -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand brand-text" href="#home">
        <img src="assets/img/D.png" alt="Logo" width="40" class="mr-2 rounded-circle">
        Laurensius Danny
      </a>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav text-center">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">My Service</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

 <!-- ===== HERO SECTION ===== -->
<section id="home" class="hero-section vh-100 d-flex align-items-center text-center position-relative">
  <div class="overlay"></div>
  <div class="container text-white">
    <!-- Foto profil -->
    <img src="assets/img/D.png" alt="Laurensius Danny" class="rounded-circle mb-3 profile-img">

    <!-- Efek ketik -->
    <h1 class="hero-name mb-3">Hello I'm Laurensius Danny</h1>
    <p class="lead">Mahasiswa Politeknik ATMI Surakarta</p>

    <!-- Tombol aksi -->
    <div class="mt-4 hero-btns">
      <a href="#contact" class="btn btn-primary btn-hero mx-2">Contact Me</a>
      
    </div>
  </div>

  <!-- SVG gelombang bawah -->
  <div class="custom-shape-divider-bottom-hero">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path d="M321.39,56.44C192.19,65.24,96.3,57.14,0,40V120H1200V16C1075.66,60.15,882.88,70.4,692.39,58.06C539.59,47.75,407.35,47.72,321.39,56.44Z" class="shape-fill"></path>
    </svg>
  </div>
</section>




  <!-- ===== ABOUT ME ===== -->
  <section id="about" class="py-5 fade-in section-dark">
    <div class="container text-white">
      <div class="row align-items-center">
        <div class="col-md-5 text-center mb-4 mb-md-0">
          <img src="assets/img/foto.jpg" class="rounded-circle img-fluid shadow-lg profile-img" alt="Me" />
        </div>
        <div class="col-md-7">
          <h2 class="section-title mb-4 fade-scroll">About Me</h2>
          <p class="fade-scroll">
            Saya adalah mahasiswa Politeknik ATMI Surakarta yang memiliki ketertarikan dalam bidang
            <strong>PLC, Sistem Kontrol, dan Machine Learning</strong>.
          </p>
          <p class="fade-scroll">
            Saya senang belajar hal baru, membangun proyek kreatif, dan bekerja dalam tim untuk menghasilkan solusi yang bermanfaat.
          </p>

          <!-- 🎨 Grafik ChartJS -->
          <div class="mt-5">
            <h5 class="text-center mb-3">My Skill Statistic</h5>
            <canvas id="skillChart" width="400" height="250"></canvas>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ===== SERVICES ===== -->
  <section id="services" class="py-5 bg-dark text-white fade-in">
    <div class="container text-center">
      <h2 class="section-title mb-4 fade-scroll">My Services</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="service-card p-4">
            <div class="icon mb-3"><i class="fas fa-code"></i></div>
            <h4>PLC</h4>
            <p>Membuat Rangkain PLC berdasarkan Kontroler.</p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="service-card p-4">
            <div class="icon mb-3"><i class="fas fa-pencil-ruler"></i></div>
            <h4>Pneumatic Hidrolik</h4>
            <p>Merancang dan Mendesain Rangkain Pneumatic dan Elecktro Pneumatic.</p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="service-card p-4">
            <div class="icon mb-3"><i class="fas fa-microchip"></i></div>
            <h4>Machine Learning</h4>
            <p>Memahami dasar Pembuatan database Sistem AI.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- ===== CONTACT ===== -->
<section id="contact" class="section text-center bg-ivory py-5">
  <div class="container">
    <h2 class="mb-4 text-navy">Contact Me</h2>
    <p class="mb-4">Silakan kirim pesan Anda melalui form berikut.</p>

    <!-- INPUT PESAN -->
    <form action="contact.php" method="POST" class="mx-auto text-left" style="max-width: 600px;">
      <div class="form-group">
        <label for="nama"><strong>Nama</strong></label>
        <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama Anda" required>
      </div>

      <div class="form-group">
        <label for="email"><strong>Email</strong></label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email Anda" required>
      </div>

      <div class="form-group">
        <label for="message"><strong>Pesan</strong></label>
        <textarea name="message" id="message" rows="4" class="form-control" placeholder="Tulis pesan Anda..." required></textarea>
      </div>

      <div class="text-center mt-4">
        <button type="submit" name="kirim" class="btn btn-primary px-4">Kirim</button>
      </div>
    </form>
  </div>
</section>


      <!-- SOCIAL CONTACT -->
      <div class="text-center mt-5">
        <h5 class="text-primary mb-3">Or Contact Me via:</h5>
        <div class="d-flex justify-content-center social-buttons">
          <a href="https://instagram.com/dann_ylaurensius" target="_blank" 
            class="btn btn-outline-light d-flex align-items-center justify-content-center mx-4">
            <i class="fab fa-instagram fa-lg text-danger mr-3"></i> Instagram
          </a>

          <a href="https://wa.me/62895337430333" target="_blank" 
            class="btn btn-outline-light d-flex align-items-center justify-content-center mx-4">
            <i class="fab fa-whatsapp fa-lg text-success mr-3"></i> WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer class="text-center py-3 text-secondary bg-black fade-in">
    <p>&copy; 2025 Laurensius Danny. All Rights Reserved.</p>
  </footer>

  <!-- ===== SCRIPT ===== -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="assets/js/script.js"></script>

  <!-- Efek mengetik -->
  <script>
    const text = "Hello, I'm Laurensius Danny";
    let i = 0;
    function typeEffect() {
      if (i < text.length) {
        document.getElementById("typing-text").textContent += text.charAt(i);
        i++;
        setTimeout(typeEffect, 100);
      }
    }
    window.onload = typeEffect;
  </script>

  <!-- Fade Scroll -->
  <script>
    (function() {
      const fadeEls = document.querySelectorAll('.fade-scroll');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) entry.target.classList.add('visible');
          else entry.target.classList.remove('visible');
        });
      }, { threshold: 0.2 });
      fadeEls.forEach(el => observer.observe(el));
    })();
  </script>

  <!-- Navbar Scroll Effect -->
  <script>
    window.addEventListener('scroll', function () {
      const navbar = document.querySelector('.navbar');
      if (!navbar) return;
      if (window.scrollY > 50) navbar.classList.add('scrolled');
      else navbar.classList.remove('scrolled');
    });
  </script>

<script>
const text = "Hello, I'm Laurensius Danny";
let i = 0;
function typeEffect() {
  if(i < text.length){
    document.getElementById("typing-text").textContent += text.charAt(i);
    i++;
    setTimeout(typeEffect, 100);
  }
}
window.onload = typeEffect;
</script>


  <!-- Chart.js -->
  <script>
let skillChart; // variable global untuk Chart.js

// Fungsi fetch data dan update chart
function fetchAndUpdateChart() {
    fetch('skills.php')
        .then(response => response.json())
        .then(data => {
            const labels = data.skill;
            const values = data.persen;
            const ctx = document.getElementById('skillChart').getContext('2d');

            if (skillChart) {
                // Update data jika chart sudah dibuat
                skillChart.data.labels = labels;
                skillChart.data.datasets[0].data = values;
                skillChart.update();
            } else {
                // Buat chart pertama kali
                skillChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: [
                                'rgba(0, 200, 245, 0.7)',
                                'rgba(0, 50, 250, 0.7)',
                                'rgba(0, 100, 230, 0.7)',
                                'rgba(0, 180, 200, 0.7)',
                                'rgba(100, 250, 150, 0.7)'
                            ],
                            borderColor: 'rgba(255, 255, 255, 0.8)',
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true,
                                backgroundColor: 'rgba(0,0,0,0.8)',
                                titleColor: '#00ffff',
                                bodyColor: '#fff',
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: { color: '#fff', font: { size: 12 } },
                                grid: { color: 'rgba(255,255,255,0.1)' }
                            },
                            x: {
                                ticks: { color: '#fff', font: { size: 12 } },
                                grid: { color: 'rgba(255,255,255,0.1)' }
                            }
                        }
                    }
                });
            }
        })
        .catch(error => console.error('Error fetching data:', error));
}

// Panggil pertama kali saat halaman load
fetchAndUpdateChart();

// Set interval setiap 5 detik untuk update otomatis
setInterval(fetchAndUpdateChart, 5000);
</script>



</body>
</html>
