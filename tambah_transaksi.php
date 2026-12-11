<?php 
    include 'koneksi.php';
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
            </form> 

        </div>

    </div> 

</body>
</html>
