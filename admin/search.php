<?php // search.php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Search"; $page = "search";
$results = null;
$q = "";

if (isset($_POST['search'])) {
    $q = mysqli_real_escape_string($conn, $_POST['q']);
    $results = mysqli_query($conn, "
        SELECT * FROM users WHERE role='student'
        AND (full_name LIKE '%$q%' OR roll_number LIKE '%$q%' OR email LIKE '%$q%' OR username LIKE '%$q%')
        ORDER BY roll_number
    ");
    logActivity($conn, $_SESSION['user_id'], "Searched: $q");
}
?>
<?php include '../includes/admin_header.php'; ?>
<div class="card">
  <h3>Search Students</h3>
  <form method="POST" style="display:flex;gap:10px;margin-bottom:15px;">
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Name, roll number, email..." style="max-width:350px;margin-bottom:0;">
    <button type="submit" name="search" class="btn btn-blue">Search</button>
  </form>
  <?php if ($results !== null): ?>
  <table>
    <tr><th>Name</th><th>Username</th><th>Roll No</th><th>Email</th><th>Semester</th><th>Action</th></tr>
    <?php while ($s = mysqli_fetch_assoc($results)): ?>
    <tr>
      <td><?= htmlspecialchars($s['full_name']) ?></td>
      <td><?= htmlspecialchars($s['username']) ?></td>
      <td><?= htmlspecialchars($s['roll_number']) ?></td>
      <td><?= htmlspecialchars($s['email']) ?></td>
      <td><?= $s['semester'] ?></td>
      <td>
        <a href="marks.php?student=<?= $s['id'] ?>" class="btn btn-blue">View Marks</a>
        <a href="students.php?edit=<?= $s['id'] ?>" class="btn btn-orange">Edit</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
