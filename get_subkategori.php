<?php
include 'koneksi.php';

if (isset($_POST['kategori_id'])) {
    $id = $_POST['kategori_id'];
    $sql = "SELECT * FROM subkategori WHERE kategori_id = '$id'";
    $result = mysqli_query($conn, $sql);

    echo '<option value="">-- Pilih Subkategori --</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['id'] . '">' . $row['nama_subkategori'] . '</option>';
    }
}
?>