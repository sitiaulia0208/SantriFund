<?php

include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $nama_target = trim($_POST['nama_target']);
    $target_nominal = $_POST['target_nominal'];
    $tanggal_target = $_POST['tanggal_target'];

    $status_target = 'berjalan';
    $id_santri = 1;
    if (
        empty($nama_target) ||
        !is_numeric($target_nominal) ||
        $target_nominal <= 0 ||
        empty($tanggal_target)
    ) {
        $pesan = "Data target tabungan tidak valid!";
    } else {
        $query = "INSERT INTO target_tabungan
                  (id_santri, nama_target, target_nominal, tanggal_target, status_target)
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);

        $stmt->bind_param(
            "isdss",
            $id_santri,
            $nama_target,
            $target_nominal,
            $tanggal_target,
            $status_target
        );

        if ($stmt->execute()) {
            $pesan = "Target tabungan berhasil ditambahkan!";
        } else {
            $pesan = "Target tabungan gagal ditambahkan!";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Target Tabungan - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F8F6FC;">

    <div class="container mt-5">

        <div class="card p-4 border-0 shadow-sm">

            <h3 class="mb-4" style="color: #594875;">
                Tambah Target Tabungan
            </h3>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Target</label>
                    <input 
                        type="text"
                        name="nama_target"
                        class="form-control"
                        placeholder="Contoh: Membeli Laptop"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Target Nominal</label>
                    <input
                        type="number"
                        name="target_nominal"
                        class="form-control"
                        placeholder="Masukkan nominal"
                        min="1"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Target</label>
                    <input
                        type="date"
                        name="tanggal_target"
                        class="form-control"
                        required>
                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn"
                    style="background-color: #594875; color:white;">
                    Simpan Target
                </button>

            </form>

            <?php if (isset($pesan)) { ?>
                <div class="alert alert-info mt-3">
                    <?= htmlspecialchars($pesan) ?>
                </div>

            <?php } ?>

            <a href="index.php?page=home"
               class="btn btn-secondary mt-3">
                Kembali
            </a>

        </div>
        
    </div>
    
</body>
</html>