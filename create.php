
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Mahasiswa</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan nama" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select class="form-control" name="jurusan" id="jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                </select>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Masukkan email" required>
            </div>
            <div class="form-group">
                <label for="rombel">Rombel</label>
                <input type="number" class="form-control" name="rombel" id="rombel" placeholder="Masukkan rombel" min="1" max="4" required>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-secondary" onclick="location.href='index.php'">Batal</button>
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
    require 'koneksi.php';
    if(isset($_POST['submit'])){
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $email = $_POST['email'];
        $rombel = $_POST['rombel'];
        
        $query = "INSERT INTO mahasiswa (nama, jurusan, email, rombel) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssi", $nama, $jurusan, $email, $rombel);
        
        if($stmt->execute()){
            header("location: index.php");
        }else{
            echo "Data Gagal Ditambahkan";
        }
    }
?>