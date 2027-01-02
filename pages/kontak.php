<?php

require_once __DIR__ . '/../koneksi.php';

$pesan_status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '' || $email === '' || $pesan === '') {

        $pesan_status = 'semua kolom wajib diisi.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan_status = 'Format email tidak valid.';

    } else {

        $query = "INSERT INTO pesan_kontak
                  (nama, email, pesan)
                  VALUES (?, ?, ?)";
                
        $stmt = $conn->prepare($query);

        if ($stmt) {

            $stmt->bind_param("sss", $nama, $email, $pesan);

            if ($stmt->execute()) {

                $pesan_status = 'Pesan berhasil dikirim.';

            } else {

                $pesan_status = 'Pesan gagal dikirim.';

            }

            $stmt->close();

        } else {

            $pesan_status = 'Terjadi kesalahan pada sistem.';

        }

    }

}

?>

<?php if ($pesan_status !== ''): ?>

    <div class="alert alert-info text-center">
        <?= htmlspecialchars($pesan_status)?>
    </div>

<?php endif;?>

<section class="container py-5">

    <div class="text-center mb-5">

        <h2 style="color: #594875; font-weight: bold;">
            Contact Santri Fund
        </h2>

        <p style="color: #76698B;">
            Hubungi kami untuk pertanyaan, saran, dan masukan.
        </p>

    </div>

    <div class="row justify-content-center g-4">

        <div class="col-md-5">

            <div class="p-4 rounded-4 h-100"
                 style="background-color: #F8F6FC;">
            
                <h4  style="color: #594875;">
                    Informasi Kontak
                </h4>

                <hr>

                <p style="color: #76698B;">
                    <strong>Pengembang:</strong>
                    Emas-Litium-Amerisium-Nitrogen-Oksigen-Tulium
                </p>

                <p style="color: #76698B;">
                    <strong>Keperluan:</strong>
                    Pertanyaan, saran, dan masukan terkait aplikasi.
                </p>

            </div>

        </div>

        <div class="col-md-7">

            <div class="p-4 rounded-4 h-100"
                 style="background-color: #F8F6FC;">
            
                <h4 style="color: #594875;">
                   Kirim Pesan
                </h4>

                <form action="#" method="POST">

                    <div class="mb-3">
                        
                        <label class="form-label"
                               style="color: #594875;">
                            Nama
                        </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama"
                           required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label"
                               style="color: #594875;">
                            Email
                        </label>
                        
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Masukkan email"
                               required>
                        
                    </div>

                    <div class="mb-3">

                        <label class="form-label"
                               style="color: #594875;">
                            Pesan
                        </label>

                        <textarea name="pesan"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan pesan..."
                                  required></textarea>

                    </div>

                    <button type="submit"
                            class="btn"
                            style="background-color: #C9B9DF;
                                   color: #594875;">
                        kirim Pesan
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>