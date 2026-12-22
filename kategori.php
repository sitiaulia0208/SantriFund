<?php

include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $nama_kategori = trim($_POST['nama_kategori']);
    $jenis_transaksi = trim($_POST['jenis_transaksi']);
    $keterangan = trim($_POST['keterangan']);

    $keterangan = ($keterangan === '') ? null : $keterangan;

    if (
        empty($nama_kategori)||
        !in_array($jenis_transaksi, ['pemasukan', 'pengeluaran'])
    ) {
        $pesan = "Data kategori tidak valid!";
    } else {

        $query_tambah = "INSERT INTO kategori_transaksi
                         (nama_kategori, jenis_transaksi, keterangan)
                         VALUES (?, ?, ?)";

        $stmt = $conn->prepare($query_tambah);

        $stmt -> bind_param(
            "sss",
            $nama_kategori,
            $jenis_transaksi,
            $keterangan
        );

        if ($stmt->execute()){
            header("Location: kategori.php");
            exit;
        } else {
            $pesan = "Kategori gagal di tambahkan!";
        }

        $stmt -> close();
    }

}

$query = "SELECT * FROM kategori_transaksi ORDER BY id_kategori ASC";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background-color: #F8F6FC;">
    
    <div class="container mt-5">

    <h2 class="mb-4">Manajemen Kategori</h2>

    <div class="card p-4">

    <h5 class="mb-3">Tambah Kategori</h5>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   placeholder="Masukkan nama kategori"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Transaksi</label>

            <select name="jenis_transaksi" class="form-select" required>
                <option value="">Pilih Jenis Transaksi</option>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan"
                      class="form-control"
                      rows="3"></textarea>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            Simpan Kategori
        </button>

    </form>

    <hr>

        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jenis Transaksi</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $no = 1;

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                ?>   
                
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_transaksi']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                        <td>
                            <a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>"
                                class="btn btn-warning btn-sm">
                                    Edit
                            </a>

                            <a href="hapus_kategori.php?id=<?= $row['id_kategori'] ?>"
                                class="btn btn-danger btn-sm">
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php 
                    }
                } else {
                ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada kategori.
                        </td>
                    </tr>
                <?php
                }
                ?>

            </tbody>

        </table>

    </div>

    </div>

</body>
</html>