<?php
// edit.php
include 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// ambil data
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);
if (!$row) {
    header('Location: index.php');
    exit;
}

$errors = [];
if (isset($_POST['submit'])) {
    $nis = trim($_POST['nis']);
    $name = trim($_POST['name']);
    $major = trim($_POST['major']);
    $year = (int) $_POST['year'];

    if ($nis === '' || $name === '' || $major === '' || $year <= 0) {
        $errors[] = 'Lengkapi semua field.';
    }

    $new_photo_name = $row['photo'];

    // Jika upload foto baru
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gagal.';
        } else {
            $allowed = ['jpg','jpeg','png','gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Format file tidak diizinkan.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = 'Ukuran file maksimal 2MB.';
            } else {
                $new_photo_name = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
                $target = __DIR__ . '/uploads/' . $new_photo_name;
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $errors[] = 'Gagal menyimpan file.';
                } else {
                    // hapus file lama jika ada
                    if (!empty($row['photo']) && file_exists(__DIR__ . '/uploads/' . $row['photo'])) {
                        @unlink(__DIR__ . '/uploads/' . $row['photo']);
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        $update_sql = "UPDATE students SET nis = ?, name = ?, major = ?, year = ?, photo = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, 'sssdsi', $nis, $name, $major, $year, $new_photo_name, $id);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Database error: ' . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Siswa</title></head>
<body>
  <h2>Edit Siswa</h2>
  <?php if (!empty($errors)): ?>
    <div style="color:red;">
      <?php foreach($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
    </div>
  <?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    NIS:<br><input type="text" name="nis" value="<?php echo htmlspecialchars($row['nis']); ?>" required><br>
    Nama:<br><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br>
    Jurusan:<br><input type="text" name="major" value="<?php echo htmlspecialchars($row['major']); ?>" required><br>
    Tahun:<br><input type="number" name="year" value="<?php echo htmlspecialchars($row['year']); ?>" required><br>
    Foto saat ini:<br>
    <?php if ($row['photo']): ?>
      <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" style="max-width:120px;"><br>
    <?php else: ?>
      (tidak ada)<br>
    <?php endif; ?>
    Ganti foto (opsional):<br><input type="file" name="photo" accept=".jpg,.jpeg,.png,.gif"><br><br>
    <button type="submit" name="submit">Update</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
