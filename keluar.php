<?php
include 'koneksi.php';
$tamu = $conn->query("SELECT * FROM tamu WHERE waktu_keluar IS NULL ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamu Keluar - Apetuwoi Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        body {
            background-image: url('https://source.unsplash.com/random/1920x1080/?night,dark');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900">
    <div class="flex flex-col items-center justify-center min-h-screen bg-black bg-opacity-25">
        <div class="w-full max-w-md bg-gray-100 dark:bg-gray-700 bg-opacity-40 backdrop-filter backdrop-blur-lg shadow-lg rounded-lg p-8">
            <h2 class="text-2xl font-bold text-center text-white mb-6">Tamu Keluar</h2>
            <form action="proses_keluar.php" method="POST" class="space-y-6">
                <div>
                    <label for="id_tamu" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Pilih Tamu yang Akan Keluar</label>
                    <select name="id_tamu" id="id_tamu" class="bg-gray-100 border border-gray-200 text-gray-900 dark:bg-gray-700 dark:border-gray-950 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                        <option value="" disabled selected>-- Pilih Nama Tamu --</option>
                        <?php
                        if ($tamu->num_rows > 0) {
                            while ($row = $tamu->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($row['id_tamu']) . '">' . htmlspecialchars($row['nama']) . ' (Instansi: ' . htmlspecialchars($row['instansi']) . ')</option>';
                            }
                        } else {
                            echo '<option value="" disabled>Tidak ada tamu di dalam</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="flex items-center justify-between gap-4 pt-4">
                    <a href="index.php" class="w-full text-white bg-sky-800 hover:bg-sky-900 focus:ring-4 focus:outline-none focus:ring-sky-950 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition duration-300 ease-in-out transform hover:scale-105">Kembali</a>
                    <button type="submit" class="w-full text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition duration-300 ease-in-out transform hover:scale-105">Keluar</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>