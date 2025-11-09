<?php
include("config.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE id=$id");
    $siswa = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data | SMK Coding</title>
</head>
<body>
    <center>
        <h2>Edit Data Pendaftar</h2>
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">
            <table>
                <tr><td>Nama</td><td><input type="text" name="nama" value="<?php echo $siswa['nama']; ?>"></td></tr>
                <tr><td>Alamat</td><td><textarea name="alamat"><?php echo $siswa['alamat']; ?></textarea></td></tr>
                <tr><td>Jenis Kelamin</td><td>
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?php if($siswa['jenis_kelamin']=='Laki-laki') echo 'checked'; ?>> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?php if($siswa['jenis_kelamin']=='Perempuan') echo 'checked'; ?>> Perempuan</label>
                </td></tr>
                <tr><td>Agama</td>
                    <td>
                        <select name="agama">
                            <?php
                            $agamaList = ['Islam', 'Protestan', 'Katolik', 'Hindu', 'Budha', 'Konghuchu', 'Lainnya'];
                            foreach($agamaList as $a){
                                echo "<option value='$a' ".($siswa['agama']==$a ? 'selected' : '').">$a</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr><td>Sekolah Asal</td><td><input type="text" name="sekolah_asal" value="<?php echo $siswa['sekolah_asal']; ?>"></td></tr>
                <tr><td colspan="2" align="center"><input type="submit" name="simpan" value="Simpan Perubahan"></td></tr>
            </table>
        </form>
        <a href="list-siswa.php">Kembali</a>
    </center>
</body>
</html>

<?php
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = $_POST['sekolah_asal'];

    $sql = "UPDATE calon_siswa SET 
            nama='$nama', 
            alamat='$alamat', 
            jenis_kelamin='$jenis_kelamin', 
            agama='$agama', 
            sekolah_asal='$sekolah_asal' 
            WHERE id=$id";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        header("Location: list-siswa.php?status=updated");
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}
?>
