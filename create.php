<?php 
    require_once(__DIR__ . "/connection.php");

    if(!$koneksi){
        die("connetion failed: " . mysqli_connect_error());
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Ambil data dari tambah.php 
        $judul = $_POST['judul']; 
        $genre = $_POST['genre'];
        $tahun = $_POST['tahun'];
        $sutradara = $_POST['sutradara'];

        $sql = "INSERT INTO film (judul, genre, tahun, sutradara) VALUES (?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssis", $judul, $genre, $tahun, $sutradara);

        if($stmt->execute()){
        // redirect ke halaman index.php
        header("Location: index.php");
        exit;
        } else {
        echo "Gagal Menambahkan Data Film: " . $stmt->error;
        }

        $stmt->close();
        $koneksi->close();
    } else {
        echo "Akses Tidak Valid.";
    }
?>