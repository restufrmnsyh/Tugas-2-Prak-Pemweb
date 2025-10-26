<?php
    require_once(__DIR__ . "/connection.php");

    if(!$koneksi){
        die("connection failed: " . mysqli_connect_error());
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        //Ambil data dari form edit.php
        $id = $_POST['id'];
        $judul = $_POST['judul'];
        $genre = $_POST['genre'];
        $tahun = $_POST['tahun'];
        $sutradara = $_POST['sutradara'];

        // Query update data dengan prepared statement
        $sql = "UPDATE film SET judul = ?, genre = ?, tahun = ?, sutradara = ? WHERE id = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssisi", $judul, $genre, $tahun, $sutradara, $id);

        if($stmt->execute()){
            header("Location: index.php"); //redirect ke index.php/halaman utama
            exit;
        } else {
            echo "Gagal update data film: " . $stmt->error;
        }

        $stmt->close();
        $koneksi->close();
    } else {
        echo "Akses tidak valid.";
    }
?>