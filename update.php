
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Mahasiswa</h2>
        <?php
            require 'koneksi.php';
            $id = $_GET['id'];
            $query = "SELECT * FROM mahasiswa WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $hasil = $stmt->get_result();
            $data = $hasil->fetch_array();
                $id = $data["id"];
                $nama = $data["nama"];
                $jurusan = $data["jurusan"];
                $email = $data["email"];
                $rombel = $data["rombel"];
        ?>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select class="form-control" name="jurusan" id="jurusan" required>
                    <option value="Teknik Informatika" <?php if($jurusan == 'Teknik Informatika') echo 'selected'; ?>>Teknik Informatika</option>
                    <option value="Sistem Informasi" <?php if($jurusan == 'Sistem Informasi') echo 'selected'; ?>>Sistem Informasi</option>
                </select>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
                <label for="rombel">Rombel</label>
                <input type="number" class="form-control" id="rombel" name="rombel" value="<?php echo htmlspecialchars($rombel); ?>" min="1" max="4" required>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-secondary" onclick="location.href='index.php'">Batal</button>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
if(isset($_POST ['update'])){
    $id = $_GET['id'];
    $nama = $_POST ['nama'];
    $jurusan = $_POST ['jurusan'];
    $email = $_POST ['email'];
    $rombel = $_POST ['rombel'];
    
    $query = "UPDATE mahasiswa SET nama=?, jurusan=?, email=?, rombel=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssii", $nama, $jurusan, $email, $rombel, $id);
    
    if($stmt->execute()){
        header("location: index.php");
    }else{
        echo "Data mahasiswa gagal diperbarui";
    }
}
?>
