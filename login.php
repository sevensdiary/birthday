<?php
    session_start(); //wajib jib jib
    require "koneksi.php";

    if(isset($_POST['submit'])){
        $nama = strtolower($_POST['nama']);
        $password = $_POST['password'];

        $query = mysqli_query($koneksi, "SELECT * FROM users where nama = '$nama' && password = '$password'");
        $cek_jumlah = mysqli_num_rows($query);

        if($cek_jumlah==0){
            echo "<script> alert('Nama atau password kamu tidak cocok!'); </script>";
        }else{
            // buat sessison. login ibarat loket masuk, ssession ini 
            // gelang tiketnya. hrs dibuat dulu di loket masuk, kan?
            $ambil_data = mysqli_fetch_assoc($query);
            $_SESSION['nama'] = $ambil_data['nama'];
            $_SESSION['user_id'] = $ambil_data['user_id'];
            $_SESSION['status'] = "login";

            echo "<script> alert('Login Berhasil!'); 
                location.href = 'dashboard.php';
            </script>";


        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <h2 class="title">Login</h2>

        <form action="login.php" method="post">
            <label for="nama">Nama</label> <br>
            <input type="text" id="nama" placeholder="Masukin nama km" name="nama" required> <br><br>

            <label for="password">Password</label> <br>
            <input type="password" id="password" name="password" placeholder="masukin password" required> <br> <br>

            <button type="submit" name="submit">Masuk</button> <br><br>
        </form>

        <div class="toggle" onclick="toggleForm()">
            Belum punya akun? <a href="registrasi.php">Sign Up</a>
        </div>
    </div>
</body>
</html>