<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Subjects"; $page = "subjects";
$msg = "";

if (isset($_POST['add'])) {
    $code = mysqli_real_escape_string($conn, $_POST['subject_code']);
    $name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $cr   = (int)$_POST['credit_hours'];
    $sem  = (int)$_POST['semester'];
    $r = mysqli_query($conn, "INSERT INTO subjects (subject_code,subject_name,credit_hours,semester) VALUES ('$code','$name',$cr,$sem)");
    $msg = $r ? "<p class='msg-success'>Subject added.</p>" : "<p class='msg-error'>Error: Code already exists.</p>";
    logActivity($conn, $_SESSION['user_id'], "Added subject: $name");
}

if (isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $cr   = (int)$_POST['credit_hours'];
    $sem  = (int)$_POST['semester'];
    mysqli_query($conn, "UPDATE subjects SET subject_name='$name',credit_hours=$cr,semester=$sem WHERE id=$id");
    $msg = "<p class='msg-success'>Subject updated.</p>";
    logActivity($conn, $_SESSION['user_id'], "Updated subject ID: $id");
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM subjects WHERE id=$id");
    $msg = "<p class='msg-success'>Subject deleted.</p>";
    logActivity($conn, $_SESSION['user_id'], "Deleted subject ID: $id");
}

$edit = null;
if (isset($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM subjects WHERE id=$id"));
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY semester, subject_name");
?>
<?php include '../includes/admin_header.php'; ?>
<?= $msg ?>

<div class="card">
  <h3><?= $edit ? 'Edit Subject' : 'Add Subject' ?></h3>
  <form method="POST">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
    <div class="form-row">
      <div>
        <label>Subject Code</label>
        <input type="text" name="subject_code" value="<?= htmlspecialchars($edit['subject_code'] ?? '') ?>" <?= $edit ? 'readonly' : 'required' ?>>
      </div>
      <div>
        <label>Subject Name</label>
        <input type="text" name="subject_name" value="<?= htmlspecialchars($edit['subject_name'] ?? '') ?>" required>
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Credit Hours</label>
        <input type="number" name="credit_hours" value="<?= $edit['credit_hours'] ?? 3 ?>" min="1" max="6">
      </div>
      <div>
        <label>Semester</label>
        <select name="semester">
          <?php for ($s = 1; $s <= 8; $s++): ?>
          <option value="<?= $s ?>" <?= ($edit['semester'] ?? 3) == $s ? 'selected' : '' ?>>Semester <?= $s ?></option>
          <?php endfor; ?>
        </select>
      </div>
    </div>
    <?php if ($edit): ?>
      <button type="submit" name="update" class="btn btn-green">Update</button>
      <a href="subjects.php" class="btn btn-gray">Cancel</a>
    <?php else: ?>
      <button type="submit" name="add" class="btn btn-blue">Add Subject</button>
    <?php endif; ?>
  </form>
</div>

<div class="card">
  <h3>All Subjects</h3>
  <table>
    <tr><th>#</th><th>Code</th><th>Subject Name</th><th>Credits</th><th>Semester</th><th>Actions</th></tr>
    <?php $i=1; while ($s = mysqli_fetch_assoc($subjects)): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td><?= htmlspecialchars($s['subject_code']) ?></td>
      <td><?= htmlspecialchars($s['subject_name']) ?></td>
      <td><?= $s['credit_hours'] ?></td>
      <td><?= $s['semester'] ?></td>
      <td>
        <a href="?edit=<?= $s['id'] ?>" class="btn btn-orange">Edit</a>
        <a href="?delete=<?= $s['id'] ?>" class="btn btn-red" onclick="return confirm('Delete?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
