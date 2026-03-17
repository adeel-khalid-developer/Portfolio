<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us – Sustainable</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* =======================
   GLOBAL
======================= */
body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  background: #f8fbff;
}

.full-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
}

/* =======================
   NAVBAR
======================= */
.navbar {
  background: #1a5bd7;
  padding: 18px 0;
}

.navbar a {
  color: #fff !important;
  font-weight: 500;
}

/* =======================
   BUTTON
======================= */
.btn-main {
  background: #ffc785;
  border: none;
  padding: 12px 26px;
  font-weight: 600;
  border-radius: 10px;
}

/* =======================
   ABOUT HERO
======================= */
.about-hero {
  background: #1a5bd7;
  color: #fff;
  padding-top: 100px;
}

.about-hero h1 {
  font-size: 52px;
  font-weight: 700;
}

.about-hero p {
  max-width: 600px;
  opacity: 0.9;
}

/* =======================
   CONTENT CARDS
======================= */
.about-card {
  background: #fff;
  padding: 35px;
  border-radius: 18px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

/* =======================
   VALUES
======================= */
.value-box {
  background: #fff;
  padding: 30px;
  border-radius: 16px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

/* =======================
   FOOTER
======================= */
.footer {
  background: #0f2a44;
  color: #cfd9e3;
}

.footer a {
  color: #cfd9e3;
  text-decoration: none;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="index.html">Sustainable</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-3">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ABOUT HERO -->
<section class="about-hero full-page">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <h1>Building Digital Experiences<br>That Matter</h1>
        <p class="mt-3">
          Sustainable is a modern digital platform focused on creating scalable, 
          user-friendly and performance-driven web solutions for businesses and individuals.
        </p>
        <button class="btn btn-main mt-4">Work With Us</button>
      </div>
    </div>
  </div>
</section>

<!-- WHO WE ARE -->
<section class="full-page">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="about-card">
          <h3>Who We Are</h3>
          <p class="mt-3">
            We are a passionate team of designers and developers who believe in clean design,
            strong architecture and meaningful digital experiences.
          </p>
          <p>
            Our goal is to help startups, businesses and professionals build
            modern platforms that scale and perform flawlessly.
          </p>
        </div>
      </div>

      <div class="col-lg-6 mt-4 mt-lg-0">
        <div class="about-card">
          <h3>What We Do</h3>
          <p class="mt-3">
            From landing pages to full-scale web applications, we specialize in
            UI/UX design, front-end development and performance optimization.
          </p>
          <p>
            Every project is crafted with attention to detail, usability and long-term growth.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CORE VALUES -->
<section class="full-page">
  <div class="container text-center">
    <h2 class="mb-5">Our Core Values</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="value-box">
          <h5>Quality First</h5>
          <p>We focus on clean, maintainable and high-quality code.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="value-box">
          <h5>User Centric</h5>
          <p>Every design decision is driven by real user experience.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="value-box">
          <h5>Scalable Solutions</h5>
          <p>We build systems that grow with your business.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer full-page">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4">
        <h4>Sustainable</h4>
        <p>Building modern digital products with purpose.</p>
      </div>

      <div class="col-md-4">
        <h6>Quick Links</h6>
        <a href="index.html">Home</a><br>
        <a href="about.html">About</a><br>
        <a href="#">Contact</a>
      </div>

      <div class="col-md-4">
        <h6>Get In Touch</h6>
        <p>Email: info@sustainable.com</p>
        <p>Phone: +92 XXX XXXXXXX</p>
      </div>
    </div>

    <p class="text-center mt-5 mb-0">
      © 2025 Sustainable. All Rights Reserved.
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
