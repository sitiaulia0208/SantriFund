<?php

include 'koneksi.php';

$id_kategori = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

$query = "SELECT * FROM kategori_transaksi
          WHERE id_kategori =?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_kategori);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Kategori tidak ditemukan!");
}

if (isset($_POST['hapus'])) {

    $query_cek = "SELECT COUNT(*) AS total
                  FROM transaksi
                  WHERE id_kategori = ?";

    $stmt_cek = $conn->prepare($query_cek);
    $stmt_cek->bind_param("i", $id_kategori);
    $stmt_cek->execute();

    $hasil_cek = $stmt_cek->get_result();
    $jumlah = $hasil_cek->fetch_assoc();

    $stmt_cek->close();

    if ($jumlah['total'] > 0) {
        $pesan = "Kategori tidak dapat dihapus karena masih digunakan dalam transaksi! ";
    } else {

        $query_hapus = "DELETE FROM kategori_transaksi
                        WHERE id_kategori = ?";

        $stmt_hapus = $conn->prepare($query_hapus);
        $stmt_hapus->bind_param("i", $id_kategori);
        
        if ($stmt_hapus->execute()) {
            header("Location: kategori.php");
            exit;
        } else {
            $pesan = "Kategori gagal dihapus!";
        }
        
        $stmt_hapus->close();

        }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Kategori - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F8F6FC;">
    
    <div class="container mt-5">

        <div class="card p-4">

            <h3 class="mb-3">Hapus Kategori</h3>

            <p>
                Apakah kamu yakin ingin menghapus kategori?
                <strong><?= htmlspecialchars($data['nama_kategori']) ?></strong>
            </p>

            <?php if (isset($pesan)) { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php } ?>

            <form method="POST">

                <button type="submit" name="hapus" class="btn btn-danger">
                    Ya, Hapus
                </button>

                <a href="kategori.php" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>

    </div>

</body>
</html>