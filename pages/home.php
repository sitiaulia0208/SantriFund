<?php

$query = "SELECT * FROM transaksi";

$result = $conn->query($query);

$total_pemasukan = 0;
while ($row = $result->fetch_assoc()){   

    if ($row['jenis_transaksi'] == 'pemasukan'){
    
        $total_pemasukan += $row['jumlah'];

    } 

}

$result = $conn->query($query);

$total_pengeluaran = 0;
while ($row = $result->fetch_assoc()){

    if ($row['jenis_transaksi'] == 'pengeluaran'){

        $total_pengeluaran += $row['jumlah'];

    }
}

$query_dompet = "SELECT SUM(saldo_awal) AS total_awal FROM dompet";

$result_dompet = $conn->query($query_dompet);

$data_dompet = $result_dompet->fetch_assoc();

$saldo_awal = $data_dompet['total_awal'] ?? 0;

$saldo_total = $saldo_awal + $total_pemasukan - $total_pengeluaran;

$query_riwayat = "SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC";
$result_riwayat = $conn->query($query_riwayat);

?>

<section class="container py-4">

    <div class="p-5 rounded-4" style="background-color: #F8F6FC;">

        <h2 style="color: #594875;" >
            السلام عليكم ورحمة الله وبركاته 🌷
        </h2>

        <h1 style="color: #594875;"> 
            Selamat datang di Santri Fund! 
        </h1>

        <p class="lead mt-3" style="color: #76698B;">
            Kelola keuangan dan tabunganmu dengan lebih mudah.
        </p>

        <a href="index.php?page=tentang"
            class="btn mt-3"
            style="background-color: #C9B9DF; color: #594875;">
             Mulai Sekarang
        </a>

    </div>

</section>

<section class="container mt-4">

    <div class="row">

        <div class="col-md-4 mb-3">

            <div class="card p-3 border-0 shadow-sm"
                 style="background-color: #F8F6FC;">

                <h5 class="text-secondary mb-2">
                    Total Saldo
                </h5>

                <h3 class="fw-bold mb-0" style="color: #594875;">
                    Rp<?= number_format($saldo_total, 0, ',', '.') ?>
                </h3>

                <p class="text-secondary small mb-0">
                    Saldo keseluruhan anda saat ini
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card p-3 border-0 shadow-sm"
                 style="background-color: #F8F6FC;">

                <h5 class="text-secondary mb-2">
                    Total Pemasukan
                </h5>

                <h3 class="fw-bold mb-0" style="color: #594875;">
                    Rp<?= number_format($total_pemasukan, 0, ',', '.') ?>
                </h3>

                <p class="text-secondary small mb-0">
                    Total pemasukan yang telah anda terima
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card  p-3 border-0 shadow-sm"
                 style="background-color: #F8F6FC;">

                <h5 class="text-secondary mb-2">
                    Total Pengeluaran
                </h5>

                <h3 class="fw-bold mb-0" style="color: #594875;">
                    Rp<?= number_format($total_pengeluaran, 0, ',', '.') ?>
                </h3>

                <p class="text-secondary small mb-0">
                    Total pengeluaran yang anda lakukan
                </p>

            </div>

        </div>

    </div>

</section>

<section class="container mt-5">

    <h4 style="color: #594875";>
        Riwayat Transaksi Saat Ini
    </h4>

    <a href="tambah_transaksi.php"
        class="btn mt-3"
        style="background-color: #594875; color: white;">
            + Tambah Transaksi    
    </a>

    <div class="table-responsive mt-3">

        <table class="table table-hover align-middle">

            <thead>
                
                <tr>
                    <th class="text-secondary">No</th>
                    <th class="text-secondary">Tanggal</th>
                    <th class="text-secondary">Keterangan</th>
                    <th class="text-secondary">Jenis</th>
                    <th class="text-secondary">Jumlah</th>
                    <th class="text-secondary">Aksi</th>
                </tr>



            </thead>

            <tbody>

                <?php 
                $no = 1;

                if ($result_riwayat->num_rows > 0){
                    while ($row = $result_riwayat->fetch_assoc()){
                     
                ?>
                    <tr> 
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['tanggal_transaksi'])) ?></td>
                        <td><?= $row['keterangan']?></td>
                        <td>
                            <span class="badge <?=$row['jenis_transaksi'] == 'pemasukan' ? 'text-bg-success' : 'text-bg-danger' ?>" >
                                <?= $row['jenis_transaksi']?>
                            </span> 
                        </td>
                        <td> Rp<?= number_format($row['jumlah'],0, ',', '.') ?></td>
                        <td>
                            <a href="edit_transaksi.php?id=<?= $row['id_transaksi'] ?>"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>
                            
                            <a href="hapus_transaksi.php?id=<?= $row['id_transaksi'] ?>"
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
                        <td colspan="6" class="text-center text-secondary py-4">
                            Belum Ada Transaksi
                        </td>
                    </tr>

                <?php
                }?>
            </tbody>

        </table>

    </div>

</section>