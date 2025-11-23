<?php
require_once "models/Prodi.php";
$prodi = new Prodi();
$data = $prodi->tampil();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Program Studi</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .card-custom {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 20px;
            background: white;
        }
        .title {
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="title">Data Program Studi</h2>
        <a href="tambah_prodi.php" class="btn btn-primary">+ Tambah Prodi</a>
    </div>

    <div class="card-custom">

        <table class="table table-striped table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Prodi</th>
                    <th>Kode</th>
                    <th>Status</th>
                    <th>Jenjang</th>
                    <th>Kaprodi</th>
                    <th>Fakultas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php while($row = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['prodi'] ?></td>
                    <td><?= $row['kode_prodi'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['jenjang'] ?></td>
                    <td><?= $row['kaprodi'] ?></td>
                    <td><?= $row['fakultas'] ?></td>
                    <td>
                        <a href="edit_prodi.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a onclick="return confirm('Yakin hapus?')" 
                           href="hapus_prodi.php?id=<?= $row['id'] ?>" 
                           class="btn btn-danger btn-sm">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
