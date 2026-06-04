<?php
// Mengimpor file koneksi
include 'koneksi.php'; // Pastikan file ini berisi informasi koneksi yang benar

// Memeriksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari form
    $first_name = $_POST['validationServer01'];
    $last_name = $_POST['validationServer02'];
    $instagram_username = $_POST['validationServerUsername'];
    $city = $_POST['validationServer03'];
    $attendance = $_POST['validationServer04'];
    $terms_accepted = isset($_POST['invalidCheck3']) ? 1 : 0;

    // Menyimpan data ke dalam tabel
    $sql = "INSERT INTO rsvp (first_name, last_name, instagram_username, city, attendance, terms_accepted) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    // Menyiapkan statement
    $stmt = $conn->prepare($sql);
    
    // Memeriksa apakah statement berhasil disiapkan
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    // Mengikat parameter
    $stmt->bind_param("sssssi", $first_name, $last_name, $instagram_username, $city, $attendance, $terms_accepted);

    // Menjalankan statement
    if ($stmt->execute()) {
        echo "Data berhasil terkirim! Terimakasih sudah mengisi form rsvp";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Menutup statement
    $stmt->close();
}

// Menutup koneksi
$conn->close();
?>