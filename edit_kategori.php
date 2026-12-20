<?php

include 'koneksi.php';

$id_kategori = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

$query = "SELECT * FROM kategori_transaksi WHERE id_kategori = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_kategori);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data){
    die("Kategori tidak ditemukan!");
}

if (isset($_POST['update'])) {

    $nama_kategori = trim($_POST['nama_kategori']);
    $jenis_transaksi = trim($_POST['jenis_transaksi']);
    $keterangan = trim($_POST['keterangan']);

    $keterangan = ($keterangan === '') ? null : $keterangan;

    if (
        empty($nama_kategori) ||
        !in_array($jenis_transaksi, ['pemasukan', 'pengeluaran'])
    ) {
        $pesan = "Data kategori tidak valid!";
    } else {

        $query_update = "UPDATE kategori_transaksi
                         SET nama_kategori = ?,
                             jenis_transaksi = ?,
                             keterangan = ?
                         WHERE id_kategori = ?";
        
        $stmt_update = $conn->prepare($query_update);

        $stmt_update->bind_param(
            "sssi",
            $nama_kategori,
            $jenis_transaksi,
            $keterangan,
            $id_kategori
        );

        if ($stmt_update->execute()){
            header("Location: kategori.php");
            exit;
        } else {
            $pesan = "Kategori gagal diperbarui!";
        }

        $stmt_update->close();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F8F6FC;">

    <div class="container mt-5">

        <div class="card p-4">
            
            <h3 class="mb-4">Edit Kategori</h3>

            <?php if (isset($pesan)) { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           value="<?= htmlspecialchars($data['nama_kategori']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>

                    <select name="jenis_transaksi" class="form-select" required>

                        <option value="pemasukan"
                            <?= $data['jenis_transaksi'] == 'pemasukan' ? 'selected' : '' ?>>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            <?= $data['jenis_transaksi'] == 'pengeluaran' ? 'selected' : '' ?>>
                            Pengeluaran
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"><?= htmlspecialchars($data['keterangan'] ?? '') ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="kategori.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>
    
</body>
</html>