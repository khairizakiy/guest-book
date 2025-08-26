<?php
include 'koneksi.php';

$id = $_POST['id_tamu'];

$sql = "UPDATE tamu SET waktu_keluar = NOW() WHERE id_tamu = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>