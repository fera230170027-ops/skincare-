<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "skincare";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek apakah ada parameter ID yang diberikan
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data dari database
    $sql = "DELETE FROM penjualan WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: form.php"); // Redirect setelah delete
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    die("ID tidak ditemukan.");
}

$conn->close();
?>
