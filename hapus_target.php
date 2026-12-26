<?php

include 'koneksi.php';

$id_santri = 1;

$id_target = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if (isset($_POST['hapus'])) {

    $query_delete = "DELETE FROM target_tabungan 
                     WHERE id_target = ?
                     AND id_santri = ?";

    $stmt_delete = $conn->prepare($query_delete);

    $stmt_delete->bind_param(
        "ii",
        $id_target,
        $id_santri
    );

    if ($stmt_delete->execute()) {
        header("Location: target_tabungan.php");
        exit;
    } else {
        die("Gagal menghapus target tabungan!");
    }
}

$query = "SELECT * FROM target_tabungan
          WHERE id_target = ?
          AND id_santri = ?";

$stmt = $conn->prepare($query);

$stmt->bind_param("ii", $id_target, $id_santri);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

if (!$data) {
    die("Target tabungan tidak ditemukan!");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Target Tabungan - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #EAE4F4;">

    <div class="container py-5">

        <div class="card mx-auto p-4 shadow-sm"
             style="max-width: 500px; background-color: #F8F6FC;">
            
                <h3 style="color: #594875;">
                    Konfirmasi Hapus Target
                </h3>

                <p>
                    <strong>Nama Target:</strong>
                    <?= htmlspecialchars($data['nama_target']) ?>
                </p>
                   
                <p>
                    <strong>Nominal:</strong>
                    Rp <?= number_format($data['target_nominal'], 0, ',', '.') ?>
                </p>

                <form method="POST"
                      action="hapus_target.php?id=<?= $id_target ?>">
                
                    <button type="submit"
                            name="hapus"
                            value="1"
                            class="btn btn-danger">
                        Ya, Hapus    
                    </button>

                    <a href="target_tabungan.php"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                </form>

            </div>
            
    </div>
    
</body>
</html>