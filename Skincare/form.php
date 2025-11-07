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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO penjualan (produk, jumlah, no_hp, alamat) VALUES ('$produk', '$jumlah', '$no_hp', '$alamat')";
    $conn->query($sql);
}

$sql = "SELECT * FROM penjualan";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - Sistem Informasi Penjualan Skincare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>SISTEM INFORMASI PENJUALAN SKINCARE</h1>
        <form action="form.php" method="POST">
            <label for="produk">Produk:</label>
            <select name="produk" id="produk" required>
                <option value="Pembersih Wajah">Pembersih Wajah</option>
                <option value="Toner">Toner</option>
                <option value="Serum">Serum</option>
                <option value="Pelembap">Pelembap</option>
            </select>

            <label for="jumlah">Jumlah:</label>
            <input type="number" name="jumlah" id="jumlah" required>

            <label for="no_hp">No HP:</label>
            <input type="text" name="no_hp" id="no_hp" required>

            <label for="alamat">Alamat:</label>
            <input type="text" name="alamat" id="alamat" required>

            <button type="submit">Simpan</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['produk']; ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td><?php echo $row['no_hp']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <button onclick="window.location.href='export_excel.php';">Export to Excel</button>
        
    </div>
</body>
</html>
