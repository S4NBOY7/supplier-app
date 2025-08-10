<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data supplier berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM supplier WHERE id_supplier = $id");
$row = mysqli_fetch_assoc($result);

// Jika form disubmit, update data
if (isset($_POST['submit'])) {
    $nama   = $_POST['nama_supplier'];
    $alamat = $_POST['alamat'];
    $telepon= $_POST['no_telepon'];
    $email  = $_POST['email'];

    $query = "UPDATE supplier 
              SET nama_supplier='$nama', alamat='$alamat', no_telepon='$telepon', email='$email'
              WHERE id_supplier=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="text-center mb-4">✏️ Edit Data Supplier</h1>
    <div class="card shadow-sm p-4">
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control" value="<?php echo $row['nama_supplier']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required><?php echo $row['alamat']; ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="<?php echo $row['no_telepon']; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
            </div>
            <button type="submit" name="submit" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
