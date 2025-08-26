<?php
// Start output buffering to capture any unwanted output
ob_start();

// Include database connection
include 'koneksi.php';

// Get the search term from the query string, ensuring it's safe
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Fetch data from the database
$query = "SELECT * FROM tamu WHERE 
         nama LIKE '%$search%' OR 
         instansi LIKE '%$search%' 
         ORDER BY waktu_masuk DESC";
$result = mysqli_query($conn, $query);

// Clean (erase) the output buffer just in case koneksi.php had output
ob_end_clean();

// --- Set Headers for CSV Download ---
$filename = "laporan_tamu_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// --- Generate CSV Content ---

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Output the column headings
fputcsv($output, array('ID Tamu', 'Nama', 'Instansi', 'Waktu Masuk', 'Waktu Keluar', 'Keperluan'));

// Loop through the data and output each row
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Sanitize data for CSV
        $csv_row = [
            $row['id_tamu'],
            $row['nama'],
            $row['instansi'],
            $row['waktu_masuk'],
            $row['waktu_keluar'] ? $row['waktu_keluar'] : 'N/A',
            $row['keperluan']
        ];
        fputcsv($output, $csv_row);
    }
}

// Close the file pointer
fclose($output);

// Close the connection
mysqli_close($conn);
exit();
?>