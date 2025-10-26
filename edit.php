<?php 
    require_once(__DIR__ . "/connection.php");

    if(!$koneksi){  // cek apakah objek koneksi tidak valid / false
        die("connection failed: " . mysqli_connect_error());
    }

    if(!isset($_GET['id'])){
        die("ID film tidak ditemukan");
    }

    $id = $_GET['id'];

    //Ambil data film berdasarkan id
    $sql = "SELECT * FROM film WHERE ID = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
        die("Film tidak ditemukan");
    }

    $data = $result->fetch_assoc();
    $stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
</head>
<body class="bg-success-subtle">
    <nav class="navbar navbar-expand-lg bg-success navbar-dark fw-bold" >
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Manajemen Film</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" aria-current="page" href="index.php">Home</a>
        <a class="nav-link active" href="tambah.php">Tambah Film</a>
      </div>
    </div>
  </div>
</nav>  

<!-- Edit Content -->
<div class="container mt-5">
    <div class="row justify-content-center ">
        <div class="col-md-7 p-3 mb-2 bg-white rounded-4">
            <h2 class="text-center mb-4 fw-bold">Edit FILM</h2>

            <!-- Form -->
            <form action="update.php" method="post">
                <!-- Hidden ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">
                <table class="table">
                    <!-- Judul FIlm -->
                    <label class="form-label">Judul Film</label>
                    <div class="input-group mb-3">
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>                    
                    </div>

                    <!-- Genre -->
                    <div class="mb-3">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-select" required>
                            <?php 
                                $genres = ['Romance', 'Action', 'Horror', 'Comedy'];
                                $currentGenre = isset($data['genre']) ? trim(strtolower($data['genre'])) : ''; //
                                foreach ($genres as $g) {
                                    $value = trim(strtolower($g));  
                                    //bandingkan genre saat ini dari database ($currentGenre) dengan genre dalam daftar ($value)
                                    $selected = ($currentGenre === $value) ? 'selected' : '';
                                    echo '<option value="'.htmlspecialchars($g).'" '.$selected.'>'.htmlspecialchars($g).'</option>';
                                }
                            ?>
                        </select>
                    </div>

                    <!-- Sutradara -->
                    <label class="form-label">Sutradara</label>
                    <div class="input-group mb-3">
                        <input type="text" name="sutradara" class="form-control" value="<?= htmlspecialchars($data['sutradara']) ?>" required>
                    </div>

                    <!-- Tahun Rilis -->
                    <label class="form-label">Tahun</label>
                    <div class="input-group mb-3">
                        <input type="number" name="tahun" class="form-control" min="1888" max="2025" value="<?= htmlspecialchars($data['tahun']) ?>" required>
                </table>
                <button type="submit" class="btn btn-success w-100 fw-bold text-dark">Update</button>
            </form>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>