<?php
// delete.php
include 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// ambil nama file dulu
$sql = "SELECT photo FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $photo);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// hapus record
$del_sql = "DELETE FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $del_sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
    // hapus file jika ada
    if ($photo && file_exists(__DIR__ . '/uploads/' . $photo)) {
        @unlink(__DIR__ . '/uploads/' . $photo);
    }
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
header('Location: index.php');
exit;
?>
