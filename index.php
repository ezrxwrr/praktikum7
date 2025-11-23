<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Daftar Mahasiswa</h2>
        <button type="button" class="btn btn-success" onclick="location.href='create.php'">Tambah Mahasiswa</button>
        <table>
            <thead>
                <tr>
                    <th style="text-align:center">No</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th style="text-align:center">Rombel</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php require 'koneksi.php';
                $hasil = mysqli_query($conn,"SELECT * FROM mahasiswa ORDER BY id");
                $no=1;
                while($data = mysqli_fetch_array($hasil)){ ?>
                    <tr>
                        <td style="text-align:center"><?php echo $no; ?></td>
                        <td><?php echo htmlspecialchars($data['nama']); ?></td>
                        <td><?php echo htmlspecialchars($data['jurusan']); ?></td>
                        <td><?php echo htmlspecialchars($data['email']); ?></td>
                        <td style="text-align:center"><?php echo $data['rombel']; ?></td>
                        <td style="text-align:center">
                            <a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-warning icon-btn" title="Edit">✏️</a>
                            <a href="delete.php?id=<?php echo $data['id']; ?>" class="btn btn-danger icon-btn" onclick="return confirmDelete()" title="Hapus">🗑️</a>
                        </td>
                    </tr>
                <?php $no++; } ?>
            </tbody>
        </table>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>