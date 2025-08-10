<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="mb-4 text-center">📦 Data Supplier</h1>
    <div class="mb-3">
        <a href="tambah.php" class="btn btn-primary">➕ Tambah Data</a>
    </div>
    <table class="table table-bordered table-striped text-center shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM supplier");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>".$row['id_supplier']."</td>
                    <td>".$row['nama_supplier']."</td>
                    <td>".$row['alamat']."</td>
                    <td>".$row['no_telepon']."</td>
                    <td>".$row['email']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id_supplier']."' class='btn btn-warning btn-sm'>Edit</a>
                        <button class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#deleteModal".$row['id_supplier']."'>Hapus</button>
                    </td>
                </tr>";

                // Modal Konfirmasi Hapus
                echo "<div class='modal fade' id='deleteModal".$row['id_supplier']."' tabindex='-1'>
                        <div class='modal-dialog'>
                            <div class='modal-content'>
                                <div class='modal-header'>
                                    <h5 class='modal-title'>Konfirmasi Hapus</h5>
                                    <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                </div>
                                <div class='modal-body'>
                                    Yakin ingin menghapus data <strong>".$row['nama_supplier']."</strong>?
                                </div>
                                <div class='modal-footer'>
                                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Batal</button>
                                    <a href='hapus.php?id=".$row['id_supplier']."' class='btn btn-danger'>Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
