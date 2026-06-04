<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// Ambil data lama
$stmt = $pdo->prepare("SELECT * FROM prestasi WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $id, ':user_id' => $_SESSION['user_id']]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lomba = trim($_POST['nama_lomba']);
    $jenis_prestasi = trim($_POST['jenis_prestasi']);
    $tingkat_lomba = $_POST['tingkat_lomba'];
    $juara = trim($_POST['juara']);
    $tahun = trim($_POST['tahun']);
    $keterangan = trim($_POST['keterangan']);
    
    $nama_file_baru = $data['sertifikat']; // default pakai berkas lama

    // Logika jika siswa ganti berkas dokumen baru
    if (isset($_FILES['sertifikat']) && $_FILES['sertifikat']['error'] == 0) {
        $nama_file = $_FILES['sertifikat']['name'];
        $tmp_file = $_FILES['sertifikat']['tmp_name'];
        $ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        
        $nama_file_baru = time() . '_' . $_SESSION['user_id'] . '.' . $ekstensi_file;
        move_uploaded_file($tmp_file, 'uploads/' . $nama_file_baru);
    }

    try {
        $sql = "UPDATE prestasi SET nama_lomba = :nama_lomba, jenis_prestasi = :jenis_prestasi, tingkat_lomba = :tingkat_lomba, juara = :juara, tahun = :tahun, sertifikat = :sertifikat, keterangan = :keterangan WHERE id = :id AND user_id = :user_id";
        $update = $pdo->prepare($sql);
        $update->execute([
            ':nama_lomba' => $nama_lomba,
            ':jenis_prestasi' => $jenis_prestasi,
            ':tingkat_lomba' => $tingkat_lomba,
            ':juara' => $juara,
            ':tahun' => $tahun,
            ':sertifikat' => $nama_file_baru,
            ':keterangan' => $keterangan,
            ':id' => $id,
            ':user_id' => $_SESSION['user_id']
        ]);
        header("Location: dashboard.php");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal memperbarui data: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Prestasi</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>Edit Data Prestasi</strong></div>
    <a href="dashboard.php" style="color: #fff;">← Batal</a>
</div>
<div class="main-content">
    <?php if(!empty($error)): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Lomba</label>
            <input type="text" name="nama_lomba" value="<?php echo htmlspecialchars($data['nama_lomba']); ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Prestasi</label>
            <input type="text" name="jenis_prestasi" value="<?php echo htmlspecialchars($data['jenis_prestasi']); ?>" required>
        </div>
        <div class="form-group">
            <label>Tingkat Lomba</label>
            <select name="tingkat_lomba">
                <?php
                $opsi = ['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];
                foreach($opsi as $o) {
                    $selected = ($data['tingkat_lomba'] == $o) ? 'selected' : '';
                    echo "<option value='$o' $selected>$o</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Juara</label>
            <input type="text" name="juara" value="<?php echo htmlspecialchars($data['juara']); ?>" required>
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" value="<?php echo htmlspecialchars($data['tahun']); ?>" required>
        </div>
        <div class="form-group">
            <label>Ganti File Bukti (Biarkan kosong jika tidak ingin diubah)</label>
            <input type="file" name="sertifikat">
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
</body>
</html>