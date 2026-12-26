<?php

include 'koneksi.php';
$id_santri = 1;

if (isset($_POST['simpan'])) {

    $nama_target = trim($_POST['nama_target']);
    $target_nominal = $_POST['target_nominal'];
    $tanggal_target = $_POST['tanggal_target'];

    $status_target = 'berjalan';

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

$query_target = "SELECT * FROM target_tabungan
                 WHERE id_santri = ?
                 ORDER BY id_target DESC";

$stmt_target = $conn->prepare($query_target);

$stmt_target->bind_param("i", $id_santri);

$stmt_target->execute();

$result_target = $stmt_target->get_result();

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

            <h4 class="mt-4 mb-3" style="color: #594875;">
                Daftar Target Tabungan
            </h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Target</th>
                            <th>Target Nominal</th>
                            <th>Tanggal Target</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_target->num_rows > 0) { ?>

                        <?php
                        $no =1;

                        while ($row = $result_target->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?=  htmlspecialchars($row['nama_target']) ?></td>
                                <td>Rp <?= number_format($row['target_nominal'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($row['tanggal_target']) ?></td>
                                <td><?= htmlspecialchars($row['status_target']) ?></td>
                                <td>
                                    <a href="edit_target.php?id=<?= $row['id_target'] ?>"
                                        class="btn btn-warning btn-sm">
                                            Edit
                                    </a>

                                    <a href="hapus_target.php?id=<?= $row['id_target'] ?>"
                                        class="btn btn-danger btn-sm">
                                         Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    
                        <?php } else { ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada target tabungan.
                                </td>

                            </tr>  

                        <?php } ?>
                    
                    </tbody>
                </table>
            </div>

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