<?php
    require "koneksi.php";

    if(isset($_POST['submit'])){
        $nama = strtolower($_POST['nama']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        //konfirmasi kata sandi yg ga cocok
        if($confirm_password !== $password){
            echo "<script>alert('Woi, konfirmasi passwordnya ga cocokkk'); </script>";
        }else{
            $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE nama = '$nama'");
            $cek_jumlah = mysqli_num_rows($cek_user);

            //kl di database udh ada nama yg sama, alias di cek jumlah nnti lebih dr 0
            if($cek_jumlah>0){
                //ini masuk ke kondisi kl di db nama nya duplikat
                echo "<script> alert('Namanya udh ada yg pake, ganti yg lain yaa bes'); </script>";
            }else{
                $masuk_db = mysqli_query($koneksi, "INSERT INTO users (nama, password) VALUES('$nama', '$password')");

                if($masuk_db){
                    echo "<script> alert('Yey daftar akun berhasil! Kembali ke Halaman Login');
                        location.href = 'login.php';
                    </script>";
                }else{
                    echo "<script> alert('Sign Up Gagal, Silakan Coba Lagii!'); </script>";
                }
            }
        }
    }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registrasi</title>
</head>
<body>
    <div class="container">
        <h2 class="title">Registrasi</h2>

        <form action="registrasi.php" method="post">
            <label for="nama">Nama</label> <br>
            <input type="text" id="nama" placeholder="Masukin nama km!" name="nama" required> <br><br>

            <label for="password">Password</label> <br>
            <input type="password" id="password" name="password" placeholder="masukin password" required> <br> <br>

            <label for="confirm_password">Konfirmasi Password</label> <br>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="masukin passwordnya lagi" required> <br> <br>
            <button type="submit" name="submit">Daftar</button> <br><br>
        </form>

        <div class="toggle" onclick="toggleForm()">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>