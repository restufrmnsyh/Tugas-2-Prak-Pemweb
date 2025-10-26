<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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

<!-- Main Content -->
<div class="container mt-5">
    <div class="row justify-content-center ">
        <div class="col-md-7 p-3 mb-2 bg-white rounded-4">
            <h2 class="text-center mb-4 fw-bold">Tambah FILM</h2>

            <!-- Form -->
            <form action="create.php" method="post">
                <table class="table">
                    <!-- Judul -->
                    <label class="form-label">Judul Film</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="floatingInput" name= "judul" placeholder="Judul Film">
                    </div>

                    <!-- Genre -->
                    <div class="mb-3">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-select" required>
                            <option value="">Pilih Genre</option>
                            <option value="Romance">Romance</option>
                            <option value="Action">Action</option>
                            <option value="Horror">Horror</option>
                            <option value="Comedy">Comedy</option>
                        </select>
                    </div>

                    <!-- Sutradara -->
                    <label class="form-label">Sutradara</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="sutradara" id="floatingInput" placeholder="Sutradara">
                    </div>

                    <!-- Tahun Rilis -->
                    <label class="form-label">Tahun</label>
                    <div class="input-group mb-3">
                        <input type="number" name="tahun" class="form-control" id="floatingInput" placeholder="Tahun"  min="1888" max="2025" required>
                    </div>
                </table>
                <button type="submit" class="btn btn-success w-100 fw-bold text-dark">Tambah</button>
            </form>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>