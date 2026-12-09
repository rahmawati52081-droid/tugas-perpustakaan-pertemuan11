<?php
require_once "koneksi.php";
require_once("auth.php");

$id = $_POST['id'];
/*echo $id;
die();*/

$query = "DELETE FROM anggota WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt,"i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: tampil_anggota.php");
    exit();
} else {
    die("Gagal menghapus data: " . mysqli_error($stmt));
}

?>