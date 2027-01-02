<?php

session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: login.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

if (isset($_POST['simpan'])) {

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    $query = "SELECT kata_sandi FROM pengguna
              WHERE id_pengguna = ?";
              
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_pengguna);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();

    if (!$user || !password_verify(
        $password_lama,
        $user['kata_sandi']
    )) {
        $pesan = "Password lama tidak sesuai!";
    } elseif (strlen($password_baru) < 8) {
        $pesan = "Password baru minimal 8 karakter!";
    }  elseif ($password_baru !== $konfirmasi_password) {
        $pesan = "Konfirmasi password tidak cocok!";
    } elseif ($password_baru === $password_lama) {
        $pesan = "Password baru harus berbeda dari password lama!";
    }else {

        $password_hash = password_hash(
            $password_baru,
            PASSWORD_DEFAULT
        );

        $query = "UPDATE pengguna
                  SET kata_sandi = ?
                  WHERE id_pengguna = ?";

        $stmt = $conn->prepare($query);

        $stmt->bind_param(
            "si",
            $password_hash,
            $id_pengguna
        );

        if ($stmt->execute()) {
            $pesan_sukses = "Password berhasil diperbarui!";
        } else {
            $pesan = "Password gagal diperbarui!";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keamanan Password - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #EAE4F4;">
    
    <div class="container py-5">

        <div class="card mx-auto p-4 shadow-sm"
             style="max-width: 450px; background-color: #F8F6FC; border: none; border-radius: 15px;">
        
            <h3 class="text-center mb-4"
                style="color: #594875;">
                Keamanan Password
            </h3>

            <form method="POST" action="password.php">
                
                <?php if (isset($pesan)) : ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($pesan_sukses)) : ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($pesan_sukses) ?>
                    </div>

                <?php endif; ?>

                <div class="mb-3">
                    
                    <label class="form-label"
                           style="color: #594875;">
                        Password Lama   
                    </label>

                    <input
                        type="password"
                        name="password_lama"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">
                    
                    <label class="form-label"
                           style="color: #594875;">
                        Password Baru  
                    </label>

                    <input
                        type="password"
                        name="password_baru"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">
                    
                    <label class="form-label"
                           style="color: #594875;">
                        Konfirmasi Password Baru  
                    </label>

                    <input
                        type="password"
                        name="konfirmasi_password"
                        class="form-control"
                        required
                    >

                </div>

                <button type="submit"
                        name="simpan"
                        class="btn w-100 text-white"
                        style="background-color: #594875;">
                    Simpan Password    
                </button>

            </form>

        </div>

    </div>

</body>
</html>