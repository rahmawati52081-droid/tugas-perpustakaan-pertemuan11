<?php
/*
Nama : Rahmawati
Kelas : TI-2D
NPM : 250102123
*/
session_start();

require_once("koneksi.php");
require_once("auth.php");

$sql = "SELECT * FROM anggota";
$data = mysqli_query($koneksi, $sql);

$array = mysqli_fetch_all($data, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan Rahma</title>
</head>
<body>
    <h2>Selamat datang <?= $_SESSION['username']?></h2>
    <h2>Data Anggota Perpustakaan</h2>
    <a href="form_anggota.php">
        <button>Form Pendaftaran Anggota</button>
    </a>

    <form action="logout.php" method="POST" style="display: inline";
    onsubmit="return confirm('Yakin ingin lanjut?');">
        <button type="submit">Logout</button>
    </form>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>No Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Aksi</th>
                <th>Edit</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($array as $ar) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($ar['no_anggota']); ?></td>
                    <td><?php echo htmlspecialchars($ar['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($ar['email']); ?></td>
                    <td><?php echo htmlspecialchars($ar['no_hp']); ?></td>
                    <td><?php echo htmlspecialchars($ar['jenis_anggota']); ?></td>
                    <td><?php echo htmlspecialchars($ar['alamat']); ?></td>
                    <td>
                        <form action="hapus_anggota.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini');">
                            <input type="hidden" name='id' value="<?= $ar['id']; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                    <td>
                        <a href="edit_anggota.php?id=<?=$ar['id']; ?>">
                            Edit
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>