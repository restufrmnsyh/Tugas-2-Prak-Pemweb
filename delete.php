<?php 
    require_once(__DIR__ ."/connection.php"); //memuat koneksi ke database

    if(!$koneksi){
        die("connection failed: " . mysqli_connect_error()); //hentikan dengan pesan error
    }

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $sql = "DELETE FROM film WHERE id = ?"; //query delete terparameter
        $stmt = $koneksi->prepare($sql); //siapkan prepared statement
        $stmt->bind_param("i", $id); //ikat parameter sebagai inetegr(id)

        if($stmt->execute()){ //eksekusi statement
            header("Location: index.php"); //jika berhasil, redirect ke index.php
            exit;
        } else {
            echo "Gagal menghapus data: " . $stmt->error; //tampilkan error
        }

        // Tutup statement dan koneksi
        $stmt->close();
        $koneksi->close();
    } else {
        echo "ID film tidak ditemukan";
    }
?>