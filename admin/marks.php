<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Marks"; $page = "marks";
$msg = "";

if (isset($_POST['save'])) {
    $sid  = (int)$_POST['student_id'];
    $subid= (int)$_POST['subject_id'];
    $int  = (float)$_POST['internal_marks'];
    $ext  = (float)$_POST['external_marks'];
    $sem  = (int)$_POST['semester'];
    $ay   = mysqli_real_escape_string($conn, $_POST['academic_year']);
    $total= $int + $ext;
    list($grade, $gp) = getGrade($total);

    $r = mysqli_query($conn, "
        INSERT INTO results (student_id,subject_id,internal_marks,external_marks,total_marks,grade,grade_point,semester,academic_year)
        VALUES ($sid,$subid,$int,$ext,$total,'$grade',$gp,$sem,'$ay')
        ON DUPLICATE KEY UPDATE
          internal_marks=$int, external_marks=$ext, total_marks=$total,
          grade='$grade', grade_point=$gp, academic_year='$ay'
    ");
    $msg = $r ? "<p class='msg-success'>Marks saved. Grade: $grade (GP: $gp)</p>" : "<p class='msg-error'>Error saving marks.</p>";
    logActivity($conn, $_SESSION['user_id'], "Saved marks: student=$sid subject=$subid total=$total");
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM results WHERE id=$id");
    $msg = "<p class='msg-success'>Result deleted.</p>";
    logActivity($conn, $_SESSION['user_id'], "Deleted result ID: $id");
}

$edit = null;
if (isset($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM results WHERE id=$id"));
}

$students = mysqli_query($conn, "SELECT id, full_name, roll_number FROM users WHERE role='student' ORDER BY roll_number");
$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");

$filter = isset($_GET['student']) ? (int)$_GET['student'] : 0;
$where  = $filter ? "WHERE r.student_id=$filter" : "";
$all_results = mysqli_query($conn, "
    SELECT r.*, u.full_name, u.roll_number, s.subject_name
    FROM results r
    JOIN users u ON r.student_id=u.id
    JOIN subjects s ON r.subject_id=s.id
    $where
    ORDER BY u.roll_number, s.subject_name
");
?>
<?php include '../includes/admin_header.php'; ?>
<?= $msg ?>

<div class="card">
  <h3>Add / Update Marks</h3>
  <form method="POST">
    <div class="form-row">
      <div>
        <label>Student</label>
        <select name="student_id" required>
          <option value="">-- Select Student --</option>
          <?php
          $saved_sid = $edit['student_id'] ?? 0;
          mysqli_data_seek($students, 0);
          while ($s = mysqli_fetch_assoc($students)): ?>
          <option value="<?= $s['id'] ?>" <?= $saved_sid == $s['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['roll_number'] . ' - ' . $s['full_name']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div>
        <label>Subject</label>
        <select name="subject_id" required>
          <option value="">-- Select Subject --</option>
          <?php
          $saved_subid = $edit['subject_id'] ?? 0;
          while ($s = mysqli_fetch_assoc($subjects)): ?>
          <option value="<?= $s['id'] ?>" <?= $saved_subid == $s['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['subject_code'] . ' - ' . $s['subject_name']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Internal Marks (max 40)</label>
        <input type="number" name="internal_marks" min="0" max="40" step="0.5" value="<?= $edit['internal_marks'] ?? '' ?>" required>
      </div>
      <div>
        <label>External Marks (max 60)</label>
        <input type="number" name="external_marks" min="0" max="60" step="0.5" value="<?= $edit['external_marks'] ?? '' ?>" required>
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
      <div>
        <label>Academic Year</label>
        <input type="text" name="academic_year" value="<?= $edit['academic_year'] ?? '2025/2026' ?>">
      </div>
    </div>
    <button type="submit" name="save" class="btn btn-blue">Save Marks</button>
    <?php if ($edit): ?><a href="marks.php" class="btn btn-gray">Cancel</a><?php endif; ?>
  </form>
</div>

<div class="card">
  <h3>All Results</h3>
  <form method="GET" style="margin-bottom:12px;display:flex;gap:10px;">
    <select name="student" style="padding:7px;border:1px solid #ccc;border-radius:4px;font-size:13px;">
      <option value="">All Students</option>
      <?php
      mysqli_data_seek($students, 0);
      while ($s = mysqli_fetch_assoc($students)): ?>
      <option value="<?= $s['id'] ?>" <?= $filter == $s['id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($s['roll_number'] . ' - ' . $s['full_name']) ?>
      </option>
      <?php endwhile; ?>
    </select>
    <button type="submit" class="btn btn-blue">Filter</button>
    <?php if ($filter): ?><a href="marks.php" class="btn btn-gray">Clear</a><?php endif; ?>
  </form>
  <table>
    <tr><th>Roll No</th><th>Student</th><th>Subject</th><th>Internal</th><th>External</th><th>Total</th><th>Grade</th><th>GP</th><th>Actions</th></tr>
    <?php while ($r = mysqli_fetch_assoc($all_results)): ?>
    <tr>
      <td><?= htmlspecialchars($r['roll_number']) ?></td>
      <td><?= htmlspecialchars($r['full_name']) ?></td>
      <td><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= $r['internal_marks'] ?></td>
      <td><?= $r['external_marks'] ?></td>
      <td><b><?= $r['total_marks'] ?></b></td>
      <td><?= $r['grade'] ?></td>
      <td><?= $r['grade_point'] ?></td>
      <td>
        <a href="?edit=<?= $r['id'] ?>" class="btn btn-orange">Edit</a>
        <a href="?delete=<?= $r['id'] ?>" class="btn btn-red" onclick="return confirm('Delete?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
