<!DOCTYPE html>
<html lang="en">
<head>
    <title>Praktikum Antar Muka Pengguna</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">    <title>praktikum7</title>
</head>
<body>
    <div class ="container">
        <center><h2>Daftar Mahasiswa Sistem Basis Data</h2></center>
        <button type="button" class="btn btn-success float-right" style ="margin:20px" onclick="location.href='create.php'">Tambah Data</button>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIM</th>
                    <th scope="col" style="text-align:center">Nama Lengkap</th>
                    <th scope="col" style="text-align:center">Kelas</th>
                    <th scope="col" style="text-align:center">Rombel</th>
                </tr>
            </thead>
            <tbody>
                <?php require 'koneksi.php';
                $hasil = mysqli_query($conn,"SELECT * FROM mahasiswa ORDER BY no");
                ?>
                <tr>
                    <?php
                        $no=1;
                        while($data = mysqli_fetch_array($hasil)){
                            echo "<th>".$no."</th>";
                            echo "<td>".$data['nim']."</td>";
                            echo "<td>".$data['nama']."</td>";
                            $kelas=$data["kelas"]==1? "Reguler" : "Internasional";
                            echo "<td style='text-align:center'>".$kelas."</td>";
                            echo "<td style='text-align:center'>".$data['rombel']."</td>";
                            echo "<td style='text-align:center'><a href='update.php?nim=".$data['nim']."' class='btn btn-warning btn-sm' title='edit'><i class='bi bi-pencil-square'></i></a>".
                            "<a href = 'delete.php?nim=$data[nim]' class='btn btn-danger btn-sm' title='hapus'><i class='bi bi-trash'></i></a></td></tr>";
                            $no++;
                        }
                    ?>
                </tr>

            </tbody>
        </table>
</body>
</html>