<?php
require 'vendor/autoload.php'; // Load PhpSpreadsheet
include 'koneksi.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$previewData = [];
$showPreview = false;
$msg = "";

// --- LOGIKA 1: JIKA TOMBOL PREVIEW DITEKAN ---
if (isset($_POST['btn_preview'])) {
    $kategori = $_POST['kategori'];
    $subkategori = $_POST['subkategori'];
    
    // Validasi file
    if (isset($_FILES['file_excel']['name']) && $_FILES['file_excel']['name'] != "") {
        $file_tmp = $_FILES['file_excel']['tmp_name'];
        
        try {
            $spreadsheet = IOFactory::load($file_tmp);
            $sheet = $spreadsheet->getActiveSheet();
            
            // LOOPING KHUSUS BARIS 15 SAMPAI 36
            for ($row = 15; $row <= 36; $row++) {
                // Ambil data spesifik cell C, D, dan H
                $valC = $sheet->getCell('C' . $row)->getValue();
                $valD = $sheet->getCell('D' . $row)->getValue();
                $valH = $sheet->getCell('H' . $row)->getValue();

                // Hanya masukkan jika salah satu kolom ada isinya (opsional)
                if (!empty($valC) || !empty($valD) || !empty($valH)) {
                    $previewData[] = [
                        'c' => $valC,
                        'd' => $valD,
                        'h' => $valH
                    ];
                }
            }
            $showPreview = true;
        } catch (Exception $e) {
            $msg = "<div class='alert alert-danger'>Error loading file: " . $e->getMessage() . "</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning'>Silakan pilih file Excel (.xlsx).</div>";
    }
}

// --- LOGIKA 2: JIKA TOMBOL SIMPAN DITEKAN ---
if (isset($_POST['btn_simpan'])) {
    $kategori = $_POST['hdn_kategori'];
    $subkategori = $_POST['hdn_subkategori'];
    $jsonData = $_POST['hdn_data']; // Data JSON dari preview
    
    $dataArray = json_decode($jsonData, true);
    
    if (!empty($dataArray)) {
        $count = 0;
        foreach ($dataArray as $row) {
            $c = mysqli_real_escape_string($conn, $row['c']);
            $d = mysqli_real_escape_string($conn, $row['d']);
            $h = mysqli_real_escape_string($conn, $row['h']);
            
            $sql = "INSERT INTO data_excel (kategori_id, subkategori_id, kolom_c, kolom_d, kolom_h) 
                    VALUES ('$kategori', '$subkategori', '$c', '$d', '$h')";
            mysqli_query($conn, $sql);
            $count++;
        }
        $msg = "<div class='alert alert-success'>Berhasil mengimpor $count baris data!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Import Excel Dependent Dropdown</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Import Excel dengan Dependent Dropdown</h4>
        </div>
        <div class="card-body">
            
            <?= $msg; ?>

            <!-- FORM IMPORT -->
            <?php if (!$showPreview): ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Kategori</label>
                        <select name="kategori" id="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $sql = mysqli_query($conn, "SELECT * FROM kategori");
                            while ($data = mysqli_fetch_array($sql)) {
                                echo "<option value='".$data['id']."'>".$data['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Subkategori</label>
                        <select name="subkategori" id="subkategori" class="form-control" required>
                            <option value="">-- Pilih Kategori Dulu --</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label>File Excel (.xlsx)</label>
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx, .xls" required>
                    <small class="text-muted">Akan membaca Cell C15-C36, D15-D36, H15-H36</small>
                </div>

                <button type="submit" name="btn_preview" class="btn btn-info text-white">Preview Data</button>
            </form>
            <?php endif; ?>

            <!-- TABEL PREVIEW -->
            <?php if ($showPreview): ?>
                <h5 class="mt-4">Preview Data Import</h5>
                <p>Pastikan data di bawah ini benar sebelum disimpan.</p>
                
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kolom C (Row 15-36)</th>
                            <th>Kolom D (Row 15-36)</th>
                            <th>Kolom H (Row 15-36)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($previewData as $d): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($d['c']) ?></td>
                            <td><?= htmlspecialchars($d['d']) ?></td>
                            <td><?= htmlspecialchars($d['h']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- FORM KONFIRMASI SIMPAN -->
                <form action="" method="post">
                    <!-- Passing data via Hidden Input -->
                    <input type="hidden" name="hdn_kategori" value="<?= $_POST['kategori'] ?>">
                    <input type="hidden" name="hdn_subkategori" value="<?= $_POST['subkategori'] ?>">
                    <input type="hidden" name="hdn_data" value='<?= json_encode($previewData) ?>'>
                    
                    <a href="index.php" class="btn btn-secondary">Batal / Upload Ulang</a>
                    <button type="submit" name="btn_simpan" class="btn btn-success">Simpan ke Database</button>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Script Dependent Dropdown
    $('#kategori').change(function(){
        var kategori_id = $(this).val();
        
        $.ajax({
            type: 'POST',
            url: 'get_subkategori.php',
            data: 'kategori_id='+kategori_id,
            success: function(response){
                $('#subkategori').html(response);
            }
        });
    });
});
</script>

</body>
</html>