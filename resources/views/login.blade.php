<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Register</title>

<style>
:root{
  --blue:#1f5bd9;
  --orange:#ffcc8a;
}
*{ box-sizing:border-box; }
body{
  margin:0;
  font-family: "Segoe UI", sans-serif;
  background: var(--blue);
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:flex-start;
  padding-top:40px;
}
.top-btns{ display:flex; gap:16px; }
button{
  padding:12px 28px;
  border-radius:30px;
  font-size:15px;
  cursor:pointer;
}
.login-btn{
  background:transparent;
  border:2px solid rgba(255,255,255,.8);
  color:white;
}
.signup-btn{
  background:var(--orange);
  border:none;
  font-weight:600;
}
.overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.35);
  display:none;
  justify-content:center;
  align-items:center;
}
.modal{
  width:360px;
  padding:32px;
  border-radius:22px;
  background:white;
}
.modal input{
  width:100%;
  padding:12px;
  margin-bottom:12px;
}
.error{
  color:red;
  text-align:center;
}
</style>
</head>

<body>

<div class="top-btns">
  <button class="login-btn" onclick="openLogin()">Sign In</button>
  <button class="signup-btn" onclick="openRegister()">Sign Up</button>
</div>

<!-- LOGIN -->
<div class="overlay" id="loginBox">
  <div class="modal">
    <h2>Login</h2>

    <form method="POST" action="/login">
      @csrf
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>

    @if(session('error'))
      <p class="error">{{ session('error') }}</p>
    @endif
  </div>
</div>

<!-- REGISTER -->
<div class="overlay" id="registerBox">
  <div class="modal">
    <h2>Register</h2>

    <form method="POST" action="/register">
      @csrf
      <input type="text" name="name" placeholder="Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
  </div>
</div>

<script>
function openLogin(){
  document.getElementById("loginBox").style.display="flex";
}
function openRegister(){
  document.getElementById("registerBox").style.display="flex";
}
</script>

</body>
</html>