<?php
include 'koneksi.php';
$nama = $_POST['nama'];
$instansi = $_POST['instansi'];
$keperluan = $_POST['keperluan'];

$sql = "INSERT INTO tamu (nama, instansi, keperluan)
VALUES ('$nama', '$instansi', '$keperluan')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}

?>