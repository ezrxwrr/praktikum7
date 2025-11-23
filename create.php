
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Praktikum Antar Muka Pengguna</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">    <title>praktikum7</title>
</head>
<body>
    <div class="container">
        <center><h2>Tambah Mahasiswa Sistem Basis Data</h2></center>
        <br>
        <div class="row justify-content-md-center">
            <div class="col-6">
                <form method="post" action="<?php $_SERVER['PHP_SELF'];?>">
                    <div class="form-group">
                        <label for="nim">NIM</label>
                        <input type="text" class="form-control" name="nim" id="nim" placeholder="ex : 4612020201">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" id="nama" placeholder="ex : Bambang">
                    </div>
                    <div class="form-group">
                        <label for="exampleFormRadioButton">Kelas</label><br>
                        <div class ="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="kelas" id="kelas1" value="1">
                            <label class="form-check-label" for="exampleRadios1">Reguler</label>
                        </div>
                        <div class ="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="kelas" id="kelas2" value="2">
                            <label class="form-check-label" for="exampleRadios2">Internasional</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Rombel</label>
                        <select class="form-control" name="rombel"  >
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary mb-2">Submit</button>
                </form> 
            </div>
        </div>
    </div>
</body>
</html>

<?php
    require 'koneksi.php';
    if(isset($_POST['submit'])){
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $rombel =$_POST['rombel'];
        $query = "INSERT INTO mahasiswa (no, nim, nama, kelas, rombel) VALUES (NULL, '$nim', '$nama', '$kelas', '$rombel')";
        $result = mysqli_query($conn, $query);
        if($result){
            header("location: index.php");
        }else{
            echo "Data Gagal Ditambahkan";
        }
    }
?>