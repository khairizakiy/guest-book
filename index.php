<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apetuwoi Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        body {
            background-image: url('https://source.unsplash.com/random/1920x1080/?nature,sky');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="flex flex-col items-center justify-center min-h-screen bg-black bg-opacity-25">
        <div class="w-full max-w-md bg-white dark:bg-gray-700 bg-opacity-40 backdrop-filter backdrop-blur-lg shadow-xl rounded-lg p-8">
            <div class="flex items-center justify-center mb-6">
                <i class="ri-fingerprint-line text-4xl text-gray-800 dark:text-gray-100"></i>
            </div>
            <h1 class="text-2xl font-bold text-center text-gray-900 dark:text-gray-100 mb-2">Buku Tamu</h1>
            <p class="text-center text-gray-700 dark:text-gray-100 mb-8">Silakan laporkan status masuk atau keluar Anda.</p>
            <div class="grid grid-cols-1 gap-6">
                <a href="masuk.php" class="flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-105">
                    <i class="ri-login-box-line mr-2"></i>
                    Tamu Masuk
                </a>
                <a href="keluar.php" class="flex items-center justify-center bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-105">
                    <i class="ri-logout-box-line mr-2"></i>
                    Tamu Keluar
                </a>
                <a href="laporan.php" class="flex items-center justify-center bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-105">
                    <i class="ri-error-warning-line mr-2"></i>
                    Lihat Laporan
                </a>
                <a href="login.php" class="flex items-center justify-center mt-10 bg-purple-500 hover:bg-purple-600 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-105">
                    <i class="ri-login-box-line mr-2"></i>
                    Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>