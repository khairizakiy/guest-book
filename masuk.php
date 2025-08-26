<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamu Masuk - Apetuwoi Tamu</title>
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
    <div class="flex flex-col items-center justify-center min-h-screen bg-black bg-opacity-25">
        <div class="w-full max-w-md bg-gray-100 dark:bg-gray-700 bg-opacity-40 backdrop-filter backdrop-blur-lg shadow-xl rounded-lg p-8">
            <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-gray-100 mb-6">Tamu Masuk</h2>
            <form action="proses_masuk.php" method="POST" class="space-y-6">
                <div>
                    <label for="nama" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-100">Nama</label>
                    <input type="text" name="nama" id="nama" class="bg-white bg-opacity-70 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>
                <div>
                    <label for="instansi" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-100">Instansi</label>
                    <input type="text" name="instansi" id="instansi" class="bg-white bg-opacity-70 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>
                <div>
                    <label for="keperluan" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-100">Keperluan</label>
                    <textarea name="keperluan" id="keperluan" rows="4" class="bg-white bg-opacity-70 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required></textarea>
                </div>
                <div class="flex items-center justify-between gap-4 pt-4">
                    <a href="index.php" class="w-full text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-900 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition duration-300 ease-in-out transform hover:scale-105">Kembali</a>
                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition duration-300 ease-in-out transform hover:scale-105">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>