
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Praktikum Antar Muka Pengguna</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<body>
    <div class="container">
        <center><h2>Edit Mahasiswa Sistem Basis Data</h2></center>
        <br>
        <div class="row justify-content-md-center">
            <div class="col-6">
                <?php
                    require 'koneksi.php';
                    $nim = $_GET['nim'];
                    $hasil = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim = '$nim'");
                    $data = mysqli_fetch_array($hasil);
                        $nim = $data["nim"];
                        $nama = $data["nama"];
                        $kelas = $data["kelas"];
                        $rombel = $data["rombel"];
                ?>
                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <div class="form-group">
                        <label for="nim">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" value="<?php echo $nim; ?>"> readonly>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama; ?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleFormRadioButton">Kelas</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="kelas" id="kelas1" value="1" <?php if($kelas == 1){echo'checked';}?>>
                            <label class="form-check-label" for="exampleRadios1">Reguler</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="kelas" id="kelas2" value="2" <?php if($kelas == 2){echo'checked';}?>>
                            <label class="form-check-label" for="exampleRadios2">Internasional</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Rombel</label>
                        <select class="form-control" name="rombel">>
                            <option value="1"<?php if($rombel == 1){echo'selected';}?>>1</option>
                            <option value="2"<?php if($rombel == 2){echo'selected';}?>>2</option>
                            <option value="3"<?php if($rombel == 3){echo'selected';}?>>3</option>
                            <option value="4"<?php if($rombel == 4){echo'selected';}?>>4</option>
                        </select>
                    </div>
                    <button type="button" name="batal" onclick="location.href='index.php'" class="btn btn-secondary mb-2">Batal</button>
                    <button type="submit" name="update" class="btn btn-warning mb-2 float-right">Perbarui</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php
if(isset($_POST ['update'])){
    $nim = $_POST ['nim'];
    $nama = $_POST ['nama'];
    $kelas = $_POST ['kelas'];
    $rombel = $_POST ['rombel'];
    $query = "UPDATE mahasiswa SET nama='$nama', kelas='$kelas', rombel='$rombel' WHERE nim='$nim'";
    $hasil = mysqli_query($conn, $query);
    if($hasil){
        header("location: index.php");
    }else{
        echo "Data mahasiswa gagal diperbarui";
    }
}
?>
