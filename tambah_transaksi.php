<?php 
    
    include 'koneksi.php';

    if (isset($_POST['simpan'])){

        $jenis_transaksi = $_POST['jenis_transaksi'];
        $jumlah = (float) $_POST['jumlah'];
        $id_kategori = (int) $_POST['id_kategori'];
        $keterangan = trim($_POST['keterangan']);
        $keterangan = ($keterangan === '') ? null : $keterangan;

        if(
            empty($jenis_transaksi)||
            empty($jumlah)||
            empty($id_kategori)||
            !in_array($jenis_transaksi, ['pemasukan','pengeluaran'])||
            !is_numeric($jumlah)||
            $jumlah <= 0
        ) {
            $pesan = "Data transaksi tidak valid!";
        } else {

            $query_cek = "SELECT * FROM kategori_transaksi
                          WHERE id_kategori = ?
                          AND jenis_transaksi = ?";
            
            $stmt_cek = $conn->prepare($query_cek);

            $stmt_cek->bind_param(
                "is",
                $id_kategori,
                $jenis_transaksi
            );

            $stmt_cek->execute();

            $hasil_cek = $stmt_cek->get_result();

            if ($hasil_cek->num_rows == 0) {

                $pesan = "Kategori tidak sesuai dengan jenis transaksi!";

            } else {

            $query = "INSERT INTO transaksi
                       (id_dompet, id_kategori, jumlah, jenis_transaksi, keterangan)
                       VALUES (1, ?, ?, ?, ?)";

            $stmt = $conn->prepare($query);

            $stmt->bind_param(
                "idss",
                $id_kategori,
                $jumlah,
                $jenis_transaksi,
                $keterangan
            );

        if ($stmt->execute()) {
            $pesan = "Transaksi berhasil disimpan!";
        } else {
            $pesan = "Transaksi gagal disimpan!";
        }

        $stmt->close();

        }

        $stmt_cek->close();
        }
    }

    $query_kategori = "SELECT * FROM kategori_transaksi";
    $result_kategori = $conn->query($query_kategori);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi |  Santri_Fund</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container py-5">

        <h2 style="color: #594875;">Tambah Transaksi</h2>

        <p class="text-secondary">
            Catatan pemasukan dan pengeluaran anda.
        </p>

        <div class="card border-0 shadow-sm rounded-4  p-4 mt-4">

            <h5 class="mb-4" style="color: #594875;">
                Formulir Transaksi
            </h5>

            <?php if(isset($pesan)) { ?>
                <div class="alert alert-info">
                    <?=htmlspecialchars($pesan) ?>
                </div>
            <?php } ?>
            

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>

                    <select name="jenis_transaksi" class="form-select">
                        <option value="">-- Pilih Jenis Transaksi--</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Transaksi</label>

                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           placeholder="Masukkan Jumlah Transaksi"
                           min="1"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Kategori Transaksi</label>

                    <select name="id_kategori" class="form-select" required>
                        <option value="">--Pilih Kategori--</option>

                        <?php 
                        while ($kategori = $result_kategori->fetch_assoc()){
                        ?>
                            <option value="<?= $kategori['id_kategori'] ?>">
                                <?= $kategori['nama_kategori']?>
                            </option>

                        <?php
                        }
                        ?>
                    </select>

                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan keterangan transaksi"></textarea>
                </div>

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" name="simpan" class="btn"
                            style="background-color: #594875; color: white;">
                        Simpan Transaksi
                    </button>

                    <a href="index.php" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>

            </form> 

        </div>

    </div> 

</body>
</html>