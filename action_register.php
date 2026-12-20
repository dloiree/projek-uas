<?php
    require('koneksi.php');
    $registerNama=$_POST['registerNama'];
    $registerEmail=$_POST['registerEmail'];
    $registerPassword=$_POST['registerPassword'];
    $registerDate=$_POST['registerDate'];
    $registerTelp=$_POST['registerTelp'];
    $registerAlamat=$_POST['registerAlamat'];

    $hasil = mysqli_query($conn, "INSERT INTO `tb_user`(`nama_lengkap`, `email`, `password`, `tanggal_lahir`, `no_telp`, `alamat`) VALUES ('$registerNama','$registerEmail','$registerPassword','$registerDate','$registerTelp','$registerAlamat')");
    if ($hasil) {
        header("Location: index.php");
        exit;
     } else {
        echo "
        <script>
            window.alert('Registrasi Gagal');
            window.history.back();
        </script>
        ";
     }
?> 