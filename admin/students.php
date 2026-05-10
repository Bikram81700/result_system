<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Students"; $page = "students";
$msg = "";

// ADD
if (isset($_POST['add'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['full_name']);
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $roll  = mysqli_real_escape_string($conn, $_POST['roll_number']);
    $sem   = (int)$_POST['semester'];
    $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $r = mysqli_query($conn, "INSERT INTO users (full_name,username,email,roll_number,semester,password,role) VALUES ('$name','$uname','$email','$roll',$sem,'$pass','student')");
    $msg = $r ? "<p class='msg-success'>Student added.</p>" : "<p class='msg-error'>Error: Username or roll already exists.</p>";
    logActivity($conn, $_SESSION['user_id'], "Added student: $name");
}

// UPDATE
if (isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email= mysqli_real_escape_string($conn, $_POST['email']);
    $roll = mysqli_real_escape_string($conn, $_POST['roll_number']);
    $sem  = (int)$_POST['semester'];
    mysqli_query($conn, "UPDATE users SET full_name='$name',email='$email',roll_number='$roll',semester=$sem WHERE id=$id");
    $msg = "<p class='msg-success'>Student updated.</p>";
    logActivity($conn, $_SESSION['user_id'], "Updated student ID: $id");
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='student'");
    $msg = "<p class='msg-success'>Student deleted.</p>";
    logActivity($conn, $_SESSION['user_id'], "Deleted student ID: $id");
}

// GET FOR EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
}

$students = mysqli_query($conn, "SELECT * FROM users WHERE role='student' ORDER BY roll_number");
?>
<?php include '../includes/admin_header.php'; ?>
<?= $msg ?>

<div class="card">
  <h3><?= $edit ? 'Edit Student' : 'Add Student' ?></h3>
  <form method="POST">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
    <div class="form-row">
      <div>
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($edit['full_name'] ?? '') ?>" required>
      </div>
      <div>
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($edit['username'] ?? '') ?>" <?= $edit ? 'readonly' : 'required' ?>>
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($edit['email'] ?? '') ?>">
      </div>
      <div>
        <label>Roll Number</label>
        <input type="text" name="roll_number" value="<?= htmlspecialchars($edit['roll_number'] ?? '') ?>" required>
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Semester</label>
        <select name="semester">
          <?php for ($s = 1; $s <= 8; $s++): ?>
          <option value="<?= $s ?>" <?= ($edit['semester'] ?? 3) == $s ? 'selected' : '' ?>>Semester <?= $s ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <?php if (!$edit): ?>
      <div>
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <?php endif; ?>
    </div>
    <?php if ($edit): ?>
      <button type="submit" name="update" class="btn btn-green">Update</button>
      <a href="students.php" class="btn btn-gray">Cancel</a>
    <?php else: ?>
      <button type="submit" name="add" class="btn btn-blue">Add Student</button>
    <?php endif; ?>
  </form>
</div>

<div class="card">
  <h3>All Students</h3>
  <table>
    <tr><th>#</th><th>Name</th><th>Username</th><th>Roll No</th><th>Email</th><th>Sem</th><th>Actions</th></tr>
    <?php $i=1; while ($s = mysqli_fetch_assoc($students)): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td><?= htmlspecialchars($s['full_name']) ?></td>
      <td><?= htmlspecialchars($s['username']) ?></td>
      <td><?= htmlspecialchars($s['roll_number']) ?></td>
      <td><?= htmlspecialchars($s['email']) ?></td>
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
