<?php
session_start();
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | BakeNOrder</title>
<link rel="stylesheet" href ="../css/login.css">
<link rel="icon" type="image/png" href="../assets/logo_kue.jpeg">
</head>

<body>

<div class="login-box">

    <div class="logo">
        <img src="../assets/logo_kue-removebg-preview.png">
        <h2>BakeNOrder</h2>
        <small>Cake and Cookies</small>
    </div>

    <form action="../konfigurasi/proses_login.php" method="POST" onsubmit="rememberLogin()">

        <input type="email" id="email" name="email" placeholder="Email" required>

        <div class="field">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="toggle" onclick="togglePassword(this)">🙈</span>
        </div>

        <div class="remember-box">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Ingat saya</label>
        </div>



        <button>Login</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="register.php">Buat akun</a>
    </div>

</div>

<script>
function togglePassword(icon){
    const pass = document.getElementById("password");

    if(pass.type === "password"){
        pass.type = "text";
        icon.textContent = "🙉";
    }else{
        pass.type = "password";
        icon.textContent = "🙈";
    }
}

// SIMPAN LOGIN
function rememberLogin(){
    if(document.getElementById("remember").checked){
        localStorage.setItem("email", document.getElementById("email").value);
        localStorage.setItem("password", document.getElementById("password").value);
    }else{
        localStorage.removeItem("email");
        localStorage.removeItem("password");
    }
}

// AMBIL SAAT HALAMAN DIBUKA
window.onload = function(){
    if(localStorage.getItem("email")){
        document.getElementById("email").value = localStorage.getItem("email");
        document.getElementById("password").value = localStorage.getItem("password");
        document.getElementById("remember").checked = true;
    }
}
</script>

</body>
</html>
