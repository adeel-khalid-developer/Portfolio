<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sustainable – Landing Page</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  font-family:'Poppins',sans-serif;
  background:#f8fbff;
  margin:0;
}

.full-page{
  min-height:100vh;
  display:flex;
  align-items:center;
}

/* NAVBAR */
.navbar{
  background:#1a5bd7;
  padding:18px 0;
}
.navbar a{color:#fff!important}

/* BUTTONS */
.btn-main{
  background:#ffc785;
  border:none;
  padding:12px 26px;
  font-weight:600;
  border-radius:10px;
}
.btn-outline{
  border:2px solid #fff;
  color:#fff;
  border-radius:10px;
}

/* HERO */
.hero{
  background:#1a5bd7;
  color:#fff;
  padding-top:100px;
}
.hero h1{font-size:54px;font-weight:700}
.hero p{max-width:480px;opacity:.9}

/* FEATURES */
.feature-card{
  background:#fff;
  padding:30px;
  border-radius:16px;
  box-shadow:0 10px 30px rgba(0,0,0,.06);
}

/* FOOTER */
.footer{
  background:#0f2a44;
  color:#cfd9e3;
}
.footer a{color:#cfd9e3;text-decoration:none}

/* =====================
   LOGIN / REGISTER MODAL
===================== */
.auth-overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  backdrop-filter:blur(6px);
  display:none;
  justify-content:center;
  align-items:center;
  z-index:2000;
}

.auth-modal{
  width:420px;
  padding:40px;
  border-radius:24px;
  background:rgba(255,255,255,.25);
  backdrop-filter:blur(18px);
  box-shadow:0 30px 80px rgba(0,0,0,.4);
  animation:pop .35s ease;
  color:#fff;
}

@keyframes pop{
  from{transform:scale(.85);opacity:0}
  to{transform:scale(1);opacity:1}
}

.auth-modal h3{
  text-align:center;
  margin-bottom:25px;
}

.auth-modal input{
  width:100%;
  padding:14px;
  border:none;
  border-radius:12px;
  margin-bottom:14px;
  outline:none;
}

.auth-modal button{
  width:100%;
  background:#ffc785;
  border:none;
  padding:14px;
  border-radius:14px;
  font-weight:600;
}

.close-btn{
  position:absolute;
  top:15px;
  right:20px;
  font-size:22px;
  cursor:pointer;
}
#name{
  color:#ffc785;
  border-right:3px solid #ffc785;
  padding-right:6px;
  animation: blink 0.8s infinite;
}

@keyframes blink{
  50%{border-color:transparent}
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand fw-bold text-white" href="#">Adeel khalid</a>
<button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto gap-3 align-items-center">
<li class="nav-item"><a class="nav-link" href="#">Home</a></li>
<li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
<li class="nav-item"><a class="nav-link" href="#">Portfolio</a></li> 
<li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
<li class="nav-item"><button class="btn btn-outline" onclick="openLogin()">Login</button></li>
<li class="nav-item"><button class="btn btn-main" onclick="openRegister()">Registor</button></li>
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero full-page">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6">
<h1>hello,<br>A'm Adeel Khalid &<br>Web developer</h1>
<p class="mt-3">Build modern, scalable and beautiful websites inspired by professional Canva designs.</p>
<script>
const text = "Adeel Khalid";
let index = 0;
const speed = 120;

function typeName(){
  if(index < text.length){
    document.getElementById("name").innerHTML += text.charAt(index);
    index++;
    setTimeout(typeName, speed);
  }
}

typeName();
</script>

<button class="btn btn-main mt-4">Contact us</button>
</div>
</div>
</div>
</section>

<!-- FEATURES -->

<h1>1</h1><br>
<h1>1</h1><br>
<h1>1</h1><br>
<h1>1</h1><br>












<!-- FOOTER -->
<footer class="footer full-page">
<div class="container text-center">
<h4>Sustainable</h4>
<p>© 2025 All Rights Reserved</p>
</div>
</footer>

<!-- LOGIN MODAL -->
<div class="auth-overlay" id="loginBox">
<div class="auth-modal position-relative">
<span class="close-btn" onclick="closeAuth()">×</span>

<h3>Welcome Back</h3>

<form method="POST" action="/login">
@csrf

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>
</div>

<!-- REGISTER MODAL -->
<div class="auth-overlay" id="registerBox">
<div class="auth-modal position-relative">
<span class="close-btn" onclick="closeAuth()">×</span>

<h3>Create Account</h3>

<form method="POST" action="/register">
@csrf

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Sign Up</button>

</form>

</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openLogin(){
  closeAuth();
  document.getElementById("loginBox").style.display="flex";
}
function openRegister(){
  closeAuth();
  document.getElementById("registerBox").style.display="flex";
}
function closeAuth(){
  document.getElementById("loginBox").style.display="none";
  document.getElementById("registerBox").style.display="none";
}
</script>

</body>
</html>
