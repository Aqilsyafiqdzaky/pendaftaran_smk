<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa Terdaftar | SMK Coding</title>
</head>
<body>
    <center>
        <h2>Siswa yang sudah mendaftar</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Sekolah Asal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM calon_siswa";
            $query = mysqli_query($conn, $sql);

            while ($siswa = mysqli_fetch_array($query)) {
                echo "<tr>";
                echo "<td>".$siswa['id']."</td>";
                echo "<td>".$siswa['nama']."</td>";
                echo "<td>".$siswa['alamat']."</td>";
                echo "<td>".$siswa['jenis_kelamin']."</td>";
                echo "<td>".$siswa['agama']."</td>";
                echo "<td>".$siswa['sekolah_asal']."</td>";

                echo "<td>";
                echo "<a href='proses-edit.php?id=".$siswa['id']."'>Edit</a> | ";
                echo "<a href='hapus.php?id=".$siswa['id']."' onclick='return confirm(\"Yakin hapus data?\");'>Hapus</a>";
                echo "</td>";

                echo "</tr>";
            }
            ?>
            </tbody>
        </table>

        <p>Total: <?php echo mysqli_num_rows($query); ?> siswa</p>
        <a href="index.php">Kembali ke Menu Utama</a>
    </center>
</body>
</html>
