<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun | BakeNOrder</title>
<link rel="stylesheet" href="../css/register.css">
<link rel="icon" type="image/png" href="../assets/logo_kue.jpeg">
</head>

<body>

<div class="register-box">

    <div class="logo">
        <img src="../assets/logo_kue-removebg-preview.png">
        <h2>BakeNOrder</h2>
        <small>Cake and Cookies</small>
    </div>

    <form action="../konfigurasi/proses_register.php" method="POST">
        <input name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <div class="field">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="toggle" onclick="togglePassword(this)">🙈</span>
        </div>


        <button>Daftar Akun</button>
    </form>

    <div class="link">
        Sudah punya akun? <a href="login.php">Login sekarang</a>
    </div>

</div>
<script>
function togglePassword(icon){
    const input = document.getElementById("password");

    if(input.type === "password"){
        input.type = "text";
        icon.textContent = "🙉";
    }else{
        input.type = "password";
        icon.textContent = "🙈";
    }
}
</script>


</script>

</body>
</html>
