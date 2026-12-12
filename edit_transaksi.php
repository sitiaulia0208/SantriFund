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

            <p>Jenis transaksi: <?= htmlspecialchars($data['jenis_transaksi'])?></p>
            <p>Jumlah: Rp<?= number_format($data['jumlah'], 0, ',' ,'.') ?></p>
            <p>Keterangan: <?= htmlspecialchars($data['keterangan'] ?? '-') ?></p>

        </div>

    </div>
    
</body>
</html>