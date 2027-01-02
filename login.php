<?php

session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $nama_akun = trim($_POST['nama_akun']);
    $password = $_POST['password'];

    $query = "SELECT 
                p.id_pengguna, 
                p.nama_pengguna, 
                p.nama_akun,
                p.kata_sandi, 
                p.status_akun, 
                p.peran,
                s.id_santri
              FROM pengguna p
              LEFT JOIN santri s
                ON p.id_pengguna = s.id_pengguna
              WHERE p.nama_akun = ?";

    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("Terjadi kesalahan pada proses login. ");
    }

    $stmt->bind_param("s", $nama_akun);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    $stmt->close();

    if ($user && $user['status_akun'] === 'aktif') {
 
        $password_valid = password_verify(
            $password,
            $user['kata_sandi']
        );

        if (
            !$password_valid &&
            hash_equals((string) $user['kata_sandi'], $password)
        ) {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $query = "UPDATE pengguna
                      SET kata_sandi = ?
                      WHERE id_pengguna = ?";

            $stmt = $conn->prepare($query);

            if ($stmt) {
                $stmt->bind_param(
                    "si",
                    $password_hash,
                    $user['id_pengguna']
                );

                $password_valid = $stmt->execute();

                $stmt->close();
            }
        }

        if ($password_valid) {

            session_regenerate_id(true);

            $_SESSION['id_pengguna'] = $user['id_pengguna'];
            $_SESSION['id_santri'] = $user['id_santri'];
            $_SESSION['nama_pengguna'] = $user['nama_pengguna'];
            $_SESSION['peran'] = $user['peran'];

            header("Location: index.php");
            exit;

        } else {
            $pesan = "Password gagal diverifikasi. Silakan coba lagi.";
        }
    } else {
        $pesan = "Usename atau password salah, atau akun tidak aktif";
    } 

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #EAE4F4;">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card p-4 shadow-sm"
             style="width: 100%; max-width: 420px;
                    background-color: #F8F6FC;
                    border: none; border-radius: 15px;">
                    
            <h3 class="text-center mb-2" style="color: #594875;">
                SantriFund
            </h3>

            <p class="text-center mb-4" style="color: #76698B;">
                Silahkan masuk ke akun Anda
            </p>

            <?php if (isset($pesan)) : ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan)?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="mb-3">
                    <label class="form-label" style="color: #594875;">
                        Nama Akun
                    </label>

                    <input type="text"
                           name="nama_akun"
                           class="form-control"
                           placeholder="Masukkan nama akun"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #594875;">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>
                </div>

                <button type="submit"
                        name="login"
                        class="btn w-100 text-white"
                        style="background-color: #594875;">
                    Login    
                </button>

            </form>
                    
        </div>

    </div>
    
</body>
</html>