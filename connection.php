<?php
    $host = "localhost";
    $port = "3306";
    $username = "root";
    $password = "";
    $database = "db_film";

    $koneksi = null;
    try {
        $koneksi = new mysqli($host, $username, $password, $database);
        if ($koneksi->connect_errno) {
            throw new Exception("Koneksi gagal: " . $koneksi->connect_error);
        }
    } catch (Exception $e) {
        die($e->getMessage());
    }
?>