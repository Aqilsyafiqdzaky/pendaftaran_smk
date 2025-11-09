<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Mahasiswa Baru | SMK Coding</title>
</head>
<body>
    <center>
        <h2>Formulir Pendaftaran Mahasiswa Baru</h2>
        <form action="proses-pendaftaran.php" method="POST">
            <table>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" required></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><textarea name="alamat" required></textarea></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>
                        <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                        <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label>
                    </td>
                </tr>
                <tr>
                    <td>Agama</td>
                    <td>
                        <select name="agama" required>
                            <option value="">--Pilih--</option>
                            <option>Islam</option>
                            <option>Protestan</option>
                            <option>Katolik</option>
                            <option>Hindu</option>
                            <option>Budha</option>
                            <option>Konghuchu</option>
                            <option>Lainnya</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Sekolah Asal</td>
                    <td><input type="text" name="sekolah_asal" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="daftar" value="Daftar">
                        <input type="reset" value="Reset">
                    </td>
                </tr>
            </table>
        </form>
        <br>
        <a href="index.php">Kembali ke Menu Utama</a>
    </center>
</body>
</html>
