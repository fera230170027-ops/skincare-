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

    // Ambil data berdasarkan ID
    $sql = "SELECT * FROM penjualan WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    // Jika data tidak ditemukan
    if (!$row) {
        die("Data tidak ditemukan.");
    }

    // Cek jika form telah disubmit
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $produk = $_POST['produk'];
        $jumlah = $_POST['jumlah'];
        $no_hp = $_POST['no_hp'];
        $alamat = $_POST['alamat'];

        // Update data di database
        $sql = "UPDATE penjualan SET produk='$produk', jumlah='$jumlah', no_hp='$no_hp', alamat='$alamat' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            header("Location: form.php"); // Redirect setelah update
        } else {
            echo "Error: " . $conn->error;
        }
    }
} else {
    die("ID tidak ditemukan.");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Sistem Informasi Penjualan Skincare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>Edit Data Penjualan</h1>
        <form action="edit.php?id=<?php echo $row['id']; ?>" method="POST">
            <label for="produk">Produk:</label>
            <select name="produk" id="produk" required>
                <option value="Pembersih Wajah" <?php echo ($row['produk'] == 'Pembersih Wajah') ? 'selected' : ''; ?>>Pembersih Wajah</option>
                <option value="Toner" <?php echo ($row['produk'] == 'Toner') ? 'selected' : ''; ?>>Toner</option>
                <option value="Serum" <?php echo ($row['produk'] == 'Serum') ? 'selected' : ''; ?>>Serum</option>
                <option value="Pelembap" <?php echo ($row['produk'] == 'Pelembap') ? 'selected' : ''; ?>>Pelembap</option>
            </select>

            <label for="jumlah">Jumlah:</label>
            <input type="number" name="jumlah" id="jumlah" value="<?php echo $row['jumlah']; ?>" required>

            <label for="no_hp">No HP:</label>
            <input type="text" name="no_hp" id="no_hp" value="<?php echo $row['no_hp']; ?>" required>

            <label for="alamat">Alamat:</label>
            <input type="text" name="alamat" id="alamat" value="<?php echo $row['alamat']; ?>" required>

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
