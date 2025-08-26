<?php 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Apetuwoi Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        body {
            background-image: url('https://source.unsplash.com/random/1920x1080/?nature,sky');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="flex flex-col items-center justify-center min-h-screen bg-black bg-opacity-25 p-4">
        <div class="w-full max-w-5xl bg-gray-100 dark:bg-gray-700 bg-opacity-50 backdrop-filter backdrop-blur-lg shadow-xl rounded-lg p-8">
            <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-gray-100 mb-6">Laporan Data Tamu</h2>
            <form action="" method="GET" class="mb-6">
                <div class="flex justify-center">
                    <input type="text" class="bg-white bg-opacity-70 border border-gray-300 text-gray-900 text-sm rounded-l-lg focus:ring-blue-500 focus:border-blue-500 block w-full max-w-xs p-2.5 placeholder-gray-500" name="search" placeholder="Cari nama atau instansi..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-r-lg" type="submit">
                        <i class="ri-search-line"></i>
                    </button>
                </div>
            </form>
            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-800">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 bg-opacity-70">
                        <tr>
                            <th scope="col" class="py-3 px-6">ID Tamu</th>
                            <th scope="col" class="py-3 px-6">Nama</th>
                            <th scope="col" class="py-3 px-6">Instansi</th>
                            <th scope="col" class="py-3 px-6">Waktu Masuk</th>
                            <th scope="col" class="py-3 px-6">Waktu Keluar</th>
                            <th scope="col" class="py-3 px-6">Keperluan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $query = "SELECT * FROM tamu WHERE 
                                 nama LIKE '%$search%' OR 
                                 instansi LIKE '%$search%' 
                                 ORDER BY waktu_masuk DESC";
                        $result = mysqli_query($conn, $query);
                        if(mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr class='bg-white bg-opacity-50 border-b border-gray-200 hover:bg-gray-50 hover:bg-opacity-70'>";
                                echo "<td class='py-4 px-6'>" . htmlspecialchars($row['id_tamu']) . "</td>";
                                echo "<td class='py-4 px-6'>" . htmlspecialchars($row['nama']) . "</td>";
                                echo "<td class='py-4 px-6'>" . htmlspecialchars($row['instansi']) . "</td>";
                                echo "<td class='py-4 px-6'>" . htmlspecialchars($row['waktu_masuk']) . "</td>";
                                echo "<td class='py-4 px-6'>" . ($row['waktu_keluar'] ? htmlspecialchars($row['waktu_keluar']) : '<em>N/A</em>') . "</td>";
                                echo "<td class='py-4 px-6'>" . htmlspecialchars($row['keperluan']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-4'>Tidak ada data yang ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-8 flex items-center justify-center gap-4">
                <a href="index.php" class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-105">
                    <i class="ri-arrow-left-line mr-2"></i>
                    Kembali
                </a>
                <a href="proses_download.php?search=<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-105">
                    <i class="ri-file-excel-2-line mr-2"></i>
                    Download Excel (.csv)
                </a>
            </div>
        </div>
    </div>
</body>
</html>