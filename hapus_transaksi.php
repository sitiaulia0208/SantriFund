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

if (isset($_POST['hapus'])) {

    $query_hapus = "DELETE FROM transaksi WHERE id_transaksi = ?";
    $stmt_hapus = $conn->prepare($query_hapus);

    $stmt_hapus->bind_param("i", $id_transaksi);

    if ($stmt_hapus->execute()) {
        header("Location: index.php?page=home");
        exit;
    } else {
        $pesan = "Transaksi gagal dihapus!";
    }

    $stmt_hapus->close();

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Transaksi - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F8F6FC;">

    <div class="container mt-5">
        <div class="card mx-auto p-4" style="max-width: 500px">

            <h3 class="text-center mb-3"> Hapus Transaksi </h3>

            <p>Apakah kamu yakin ingin menghapus data transaksi ini?</p>

            <p>
                <strong>Jenis Transaksi:</strong>
                <?= htmlspecialchars($data['jenis_transaksi']) ?>
            </p>

            <p>
                <strong>Jumlah</strong>
                Rp<?= number_format($data['jumlah'],0, ',', '.') ?>
            </p>

            <p>
                <strong>Keterangan</strong>
                <?= htmlspecialchars($data['keterangan'] ?? '.')  ?>
            </p>

            <form method="POST">
                <button type="submit" name="hapus" class="btn btn-danger">
                    Ya, Hapus Transaksi
                </button>

                <a href="index.php?page=home" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>
</body>
</html>