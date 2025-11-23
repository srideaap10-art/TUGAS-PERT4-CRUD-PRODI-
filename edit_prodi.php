<?php
require_once "models/Prodi.php";

$prodi = new Prodi();
$id = $_GET['id'];

$data = $prodi->getById($id); // FIX DI SINI (tadinya detail())

// Ambil hasil query
$row = $data->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .card-custom {
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background: #fff;
        }
        h3 { font-weight: 700; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card-custom">
        
        <h3 class="mb-4">Edit Program Studi</h3>

        <form action="update_prodi.php" method="POST">

            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <div class="mb-3">
                <label class="form-label">Prodi</label>
                <input type="text" name="prodi" class="form-control" value="<?= $row['prodi'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Prodi</label>
                <input type="text" name="kode" class="form-control" value="<?= $row['kode_prodi'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="aktif" <?= $row['status']=="aktif" ? "selected":"" ?>>Aktif</option>
                    <option value="tidak aktif" <?= $row['status']=="tidak aktif" ? "selected":"" ?>>Tidak Aktif</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenjang</label>
                <input type="text" name="jenjang" class="form-control" value="<?= $row['jenjang'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kaprodi</label>
                <input type="text" name="kaprodi" class="form-control" value="<?= $row['kaprodi'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" class="form-control" value="<?= $row['fakultas'] ?>" required>
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>
