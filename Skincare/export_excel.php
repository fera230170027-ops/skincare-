<?php 
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "skincare";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Menangani data yang ditambahkan ke database
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO penjualan (produk, jumlah, no_hp, alamat) VALUES ('$produk', '$jumlah', '$no_hp', '$alamat')";
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Mengambil data dari database
$sql = "SELECT * FROM penjualan";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Penjualan Skincare</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>Sistem Informasi Penjualan Skincare</h1>

        <!-- Form untuk menambah data -->
        <div class="form-container">
            <h2>Tambah Data Penjualan</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="produk">Produk:</label>
                    <select name="produk" id="produk" required>
                        <option value="Pembersih Wajah">Pembersih Wajah</option>
                        <option value="Toner">Toner</option>
                        <option value="Serum">Serum</option>
                        <option value="Pelembap">Pelembap</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah:</label>
                    <input type="number" name="jumlah" id="jumlah" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No HP:</label>
                    <input type="text" name="no_hp" id="no_hp" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat:</label>
                    <input type="text" name="alamat" id="alamat" required>
                </div>

                <button type="submit">Simpan</button>
            </form>
        </div>

        <!-- Tabel untuk menampilkan data -->
        <h2>Data Penjualan</h2>
        <table id="dataTable">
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
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['produk']; ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td><?php echo $row['no_hp']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Tombol untuk export ke Excel dan PDF -->
        <button onclick="exportToExcel()">Export to Excel</button>
        
    </div>

    <script>
        // Fungsi untuk export ke Excel menggunakan SheetJS
        function exportToExcel() {
            const table = document.getElementById("dataTable");
            const wb = XLSX.utils.table_to_book(table, {sheet: "Penjualan"});
            XLSX.writeFile(wb, "penjualan_skincare.xlsx");
        }

        // Fungsi untuk export ke PDF menggunakan jsPDF
        function exportToPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            const table = document.getElementById("dataTable");
            let rows = [];
            
            // Membaca tabel dan mengubahnya menjadi array
            for (let i = 1; i < table.rows.length; i++) {
                let row = table.rows[i];
                let rowData = [];
                for (let j = 0; j < row.cells.length - 1; j++) { // Mengabaikan kolom Actions
                    rowData.push(row.cells[j].innerText);
                }
                rows.push(rowData);
            }
            
            doc.autoTable({
                head: [['Produk', 'Jumlah', 'No HP', 'Alamat']],
                body: rows,
            });
            
            doc.save('penjualan_skincare.pdf');
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>
