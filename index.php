<?php 
    include 'connection.php';
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
  <body>
  <nav class="navbar navbar-expand-lg bg-success navbar-dark fw-bold" >
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Manajemen Film</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        <a class="nav-link" href="tambah.php">Tambah Film</a>
      </div>
    </div>
  </div>
</nav>  

<!-- Main Content -->
<div class="container mt-5">
    <div class="row">
        <div class= "col-md-6">
            <h2>Selamat Datang di Manajemen Film</h2>
            <p class="fw-bold">Ini adalah daftar film Anda.</p>
            <?php
            // Query untuk mengambil semua data film
            $sql = "SELECT * FROM film";
            $result = $koneksi->query($sql);
            $no = 1;

            if ($result && $result->num_rows > 0) {
                echo '<table class="table table-bordered">';
                echo '<thead class="table-success">';
                echo '<tr>
                        <th>No</th>
                        <th>Judul Film</th>
                        <th>Genre</th>
                        <th>Tahun Rilis</th>
                        <th>Sutradara</th>
                        <th>Aksi</th>
                    </tr>';
                echo '</thead><tbody>';
                
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$no++."</td>
                            <td>".htmlspecialchars($row['judul'])."</td>
                            <td>".htmlspecialchars($row['genre'])."</td>
                            <td>".htmlspecialchars($row['tahun'])."</td>
                            <td>".htmlspecialchars($row['sutradara'])."</td>
                            <td>
                                <a href='edit.php?id=".$row['id']."' class='btn btn-primary btn-sm'>Edit</a>
                                <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah kamu yakin ingin menghapus film ini?')\">Delete</a>
                            </td>
                        </tr>";
                }

                echo '</tbody></table>';
            } else {
                echo '<table class= "table table-bordered table-striped">';
                echo '<thead class= "table-success">';
                echo '<tr>
                        <th>No</th>
                        <th>Judul Film</th>
                        <th>Genre</th>
                        <th>Tahun Rilis</th>
                        <th>Sutradara</th>
                        <th>Aksi</th>
                    </tr>';
                echo '</thead><tbody>';
                echo '<tr><td colspan="6" class="text-center">Tidak ada data film.</td></tr>';
                }
                echo '</tbody></table>'
            ?>
        </div>
        <div class="col-md-6 d-flex justify-content-center">
        <img src="logo.jpg" alt="logo" class="img-fluid mb-3">
        </div>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>