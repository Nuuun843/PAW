<?php
// add.php
include 'db.php';

$errors = [];
if (isset($_POST['submit'])) {
    $nis = trim($_POST['nis']);
    $name = trim($_POST['name']);
    $major = trim($_POST['major']);
    $year = (int) $_POST['year'];

    // Validasi sederhana
    if ($nis === '' || $name === '' || $major === '' || $year <= 0) {
        $errors[] = 'Lengkapi semua field.';
    }

    // Handle upload
    $photo_name = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gagal.';
        } else {
            $allowed = ['jpg','jpeg','png','gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Format file tidak diizinkan. Hanya JPG/PNG/GIF.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = 'Ukuran file maksimal 2MB.';
            } else {
                $photo_name = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
                $target = __DIR__ . '/uploads/' . $photo_name;
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $errors[] = 'Gagal menyimpan file.';
                }
            }
        }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO students (nis, name, major, year, photo) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'sssds', $nis, $name, $major, $year, $photo_name);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Database error: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Tambah Siswa</title></head>
<body>
  <h2>Tambah Siswa</h2>
  <?php if (!empty($errors)): ?>
    <div style="color:red;">
      <?php foreach($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
    </div>
  <?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    NIS:<br><input type="text" name="nis" required><br>
    Nama:<br><input type="text" name="name" required><br>
    Jurusan:<br><input type="text" name="major" required><br>
    Tahun (contoh: 2024):<br><input type="number" name="year" required><br>
    Foto (opsional):<br><input type="file" name="photo" accept=".jpg,.jpeg,.png,.gif"><br><br>
    <button type="submit" name="submit">Simpan</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
