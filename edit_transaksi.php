<?php

include 'koneksi.php';

$id_transaksi = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_transaksi <= 0) {
    die("ID transaksi tidak valid!");
}

$query = "SELECT * FROM transaksi WHERE id_transaksi = ?";
$stmt = $conn->prepare($query);

$stmt->bind_param("i", $id_transaksi);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0){
    die("Transaksi tidak ditemukan!");
}

$data = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $jenis_transaksi = $_POST ['jenis_transaksi'];
    $jumlah = (float) $_POST['jumlah'];
    $keterangan = trim($_POST['keterangan']);

    $keterangan = ($keterangan === '') ? null : $keterangan;

    if (
        !in_array($jenis_transaksi, ['pemasukan', 'pengeluaran']) ||
        !is_numeric($jumlah)||
        $jumlah <= 0 
    ) {

        $pesan = "Data transaksi tidak valid!";
    
    } else {

        $query_cek = " SELECT * FROM kategori_transaksi
                       WHERE id_kategori = ?
                       AND jenis_transaksi = ? ";

        $stmt_cek = $conn->prepare($query_cek);

        $stmt_cek->bind_param(
            "is",
            $data['id_kategori'],
            $jenis_transaksi
        );

        $stmt_cek->execute();

        $hasil_cek = $stmt_cek->get_result();

        if ($hasil_cek->num_rows == 0) {

            $pesan = "Kategori tidak sesuai dengan jenis transaksi!";

        } else {

            $query_update = "UPDATE transaksi
                             SET jumlah = ?,
                                 jenis_transaksi = ?,
                                 keterangan = ?
                             WHERE id_transaksi =?";

            $stmt_update = $conn->prepare($query_update);

            $jumlah = (float) $jumlah;

            $stmt_update->bind_param(
                "dssi",
                $jumlah,
                $jenis_transaksi,
                $keterangan,
                $id_transaksi
            );

            if ($stmt_update->execute()) {
                $pesan = "Transaksi berhasil di perbarui!";
                
                $data['jumlah'] = $jumlah;
                $data['jenis_transaksi'] = $jenis_transaksi;
                $data['keterangan'] = $keterangan;
            } else {
                $pesan = "Transaksi gagal di perbarui!";
            }

            $stmt_update->close();
        }

        $stmt_cek->close();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi || Santri_Fund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F8F6FC;">

    <div class="container py-5">

        <h2 style="color: #594875;">Edit Transaksi</h2>
        <p class="text-secondary">Memperbarui catatan transaksi</p>

        <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">

            <h5 class="mb-4" style="color: #594875;">
                Edit Formulir Transaksi!
            </h5>

            <?php if (isset($pesan)) { ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php } ?>

            <form action="" method="POST">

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
                    <label class="form-label">Jumlah Transaksi (Rp)</label>
                    <input type="number" name="jumlah"
                           class="form-control"
                           value="<?= $data['jumlah'] ?>"
                           min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"><?= htmlspecialchars($data['keterangan'] ?? '') ?>
                    </textarea>
                </div>

                <button type="submit" name="update" class="btn text-white"
                        style="background-color: #594875;">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-outline-secondary">
                    Kembali
                </a>                
            </form>

        </div>

    </div>
    
</body>
</html>