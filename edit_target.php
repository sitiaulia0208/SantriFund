<?php 

include 'koneksi.php';

$id_target = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

$id_santri = 1;

if (isset($_POST['update'])) {

    $nama_target = trim($_POST['nama_target']);
    $target_nominal = $_POST['target_nominal'];
    $tanggal_target = $_POST['tanggal_target'];

    if (
        empty($nama_target) ||
        !is_numeric($target_nominal) ||
        $target_nominal <= 0 ||
        empty($tanggal_target)
    ) {
        die("Data target tabungan tidak valid!");
    }

    $query_update = "UPDATE target_tabungan
                     SET nama_target = ?,
                         target_nominal = ?,
                         tanggal_target = ?
                     WHERE id_target = ?
                     AND id_santri = ?";
    $stmt_update = $conn->prepare($query_update);

    $stmt_update->bind_param(
        "sdsii",
        $nama_target,
        $target_nominal,
        $tanggal_target,
        $id_target,
        $id_santri
    );

    if ($stmt_update->execute()) {
        header("Location: target_tabungan.php");
        exit;
    } else {
        die("Gagal memperbarui target tabungan!");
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
    <title>Edit Target Tabungan SantriFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #EAE4F4;
            color: #76698B;
        }

        .card-edit {
            background-color: #F8F6FC;
            border: none;
            border-radius: 15px;
        }

        h2 {
            color: #594875;
            font-weight: 600;
        }

        .form-label {
            color: #594875;
            font-weight: 500;
        }

        .form-control {
            border-color: #C9B9DF;
        }

        .form-control:focus {
            border-color: #594875;
            box-shadow: 0 0 0 0.2rem rgba(118, 105, 139, 0.15);
        }

        .btn-simpan {
            background-color: #594875;
            color: white;
        }

        .btn-simpan:hover {
            background-color: #76698B;
            color: white;
        }

    </style>
</head>
<body>
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-7 col-lg-6">

                <div class="card card-edit shadow-sm p-4">

                    <h2 class="mb-2">Edit Target Tabungan</h2>

                    <p class="text-muted mb-4">
                        Perbarui informasi target tabunganmu.
                    </p>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Target</label>
                            <input type="text" 
                                   name="nama_target"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['nama_target']) ?>"
                                   required
                                   >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nominal Target</label>
                            <input
                                type="number"
                                name="target_nominal"
                                class="form-control"
                                value="<?= htmlspecialchars($data['target_nominal']) ?>"
                                min="1"
                                required
                                >
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Tanggal Target</label>
                            <input
                                type="date"
                                name="tanggal_target"
                                class="form-control"
                                value="<?= htmlspecialchars($data['tanggal_target']) ?>"
                                required
                                >
                        </div>
                        
                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                name="update"
                                class="btn btn-simpan flex-fill"
                            >
                                Simpan Perubahan
                            </button>

                            <a href="target_tabungan.php"
                               class="btn btn-outline-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    
    </div>
</body>
</html>