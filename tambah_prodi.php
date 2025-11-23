<?php
require_once "models/Prodi.php";
$prodi = new Prodi();

if(isset($_POST['simpan'])){
    $prodi->tambah($_POST['prodi'], $_POST['kode_prodi'], $_POST['status'], 
                   $_POST['jenjang'], $_POST['kaprodi'], $_POST['fakultas']);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .card-custom {
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h3 { font-weight: 700; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card card-custom">
        <h3 class="mb-4">Tambah Program Studi</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Nama Prodi</label>
                <input type="text" name="prodi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Kode Prodi</label>
                <input type="text" name="kode_prodi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="aktif">Aktif</option>
                    <option value="tidak aktif">Tidak Aktif</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Jenjang</label>
                <select name="jenjang" class="form-control" required>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="D3">D3</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Kaprodi</label>
                <input type="text" name="kaprodi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Fakultas</label>
                <input type="text" name="fakultas" class="form-control" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
