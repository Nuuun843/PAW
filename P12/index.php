<?php
// index.php
include 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 5;
$start = ($page - 1) * $limit;

// Count total rows (with search)
$like = '%' . $search . '%';
$count_sql = "SELECT COUNT(*) as total FROM students WHERE name LIKE ? OR nis LIKE ? OR major LIKE ?";
$stmt = mysqli_prepare($conn, $count_sql);
mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$pages = $total > 0 ? ceil($total / $limit) : 1;

// Fetch page rows
$sql = "SELECT id, nis, name, major, year, photo, created_at
        FROM students
        WHERE name LIKE ? OR nis LIKE ? OR major LIKE ?
        ORDER BY id DESC
        LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sssii', $like, $like, $like, $start, $limit);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Siswa</title>
  <style>
    body { font-family: Arial; max-width: 900px; margin: 20px auto; }
    table { border-collapse: collapse; width:100%; }
    th, td { border:1px solid #ccc; padding:8px; text-align:left; }
    img { max-width:80px; height:auto; }
    .pagination a { padding:6px 10px; border:1px solid #ccc; margin-right:4px; text-decoration:none; }
    .actions a { margin-right:6px; }
  </style>
</head>
<body>
  <h2>Daftar Siswa</h2>

  <form method="GET" style="margin-bottom:10px;">
    <input type="text" name="search" placeholder="Cari nama / NIS / jurusan..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Cari</button>
    <a href="add.php" style="margin-left:10px;">+ Tambah Siswa</a>
  </form>

  <table>
    <tr>
      <th>ID</th>
      <th>NIS</th>
      <th>Nama</th>
      <th>Jurusan</th>
      <th>Tahun</th>
      <th>Foto</th>
      <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($res)) : ?>
      <tr>
        <td><?php echo htmlspecialchars($row['id']); ?></td>
        <td><?php echo htmlspecialchars($row['nis']); ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['major']); ?></td>
        <td><?php echo htmlspecialchars($row['year']); ?></td>
        <td>
          <?php if ($row['photo']): ?>
            <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" alt="foto">
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
        <td class="actions">
          <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
          <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <div class="pagination" style="margin-top:12px;">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" <?php if ($i == $page) echo 'style="font-weight:bold;background:#eef;"'; ?>><?php echo $i; ?></a>
    <?php endfor; ?>
  </div>

</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
