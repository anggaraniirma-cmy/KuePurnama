<?php
session_start();
include "../config/koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,"SELECT * FROM users WHERE email='$email'");
$data = mysqli_fetch_assoc($query);

if($data && password_verify($password, $data['password'])){

    $_SESSION['user_id'] = $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role']; // PENTING

    if($data['role'] == 'admin'){
        header("Location: ../Admin/dashboard.php");
    }else{
        header("Location: ../index.php");
    }
    exit;

}else{
    echo "<script>
        alert('Login gagal!');
        window.location='../users/login.php';
    </script>";
}
?>
