<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireStudent();
$title = "Dashboard"; $page = "dashboard";

$uid     = $_SESSION['user_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
$pref    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user_preferences WHERE user_id=$uid"));
$view    = $pref['view_type'] ?? 'gpa';

$results = mysqli_query($conn, "
    SELECT r.*, s.subject_name, s.subject_code
    FROM results r JOIN subjects s ON r.subject_id=s.id
    WHERE r.student_id=$uid ORDER BY s.subject_name
");

$rows  = mysqli_fetch_all($results, MYSQLI_ASSOC);
$total = count($rows);
$gp    = $total > 0 ? round(array_sum(array_column($rows,'grade_point')) / $total, 2) : 0;
$pct   = $total > 0 ? round(array_sum(array_column($rows,'total_marks')) / $total, 1) : 0;
$passed= count(array_filter($rows, fn($r) => $r['grade'] != 'F'));

logActivity($conn, $uid, "Viewed dashboard");
?>
<?php include '../includes/student_header.php'; ?>

<div class="stats">
  <div class="stat-box"><h4><?= $total ?></h4><p>Subjects</p></div>
  <div class="stat-box"><h4><?= $passed ?></h4><p>Passed</p></div>
  <div class="stat-box"><h4><?= $gp ?></h4><p>GPA</p></div>
  <div class="stat-box"><h4><?= $pct ?>%</h4><p>Average</p></div>
</div>

<div class="card">
  <h3>My Results — <?= htmlspecialchars($student['full_name']) ?> (<?= htmlspecialchars($student['roll_number']) ?>)</h3>
  <?php if (count($rows) > 0): ?>
  <table>
    <tr>
      <th>Subject</th><th>Internal</th><th>External</th><th>Total</th><th>Grade</th>
      <th><?= $view == 'gpa' ? 'Grade Point' : 'Percentage' ?></th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= $r['internal_marks'] ?></td>
      <td><?= $r['external_marks'] ?></td>
      <td><b><?= $r['total_marks'] ?></b></td>
      <td><?= $r['grade'] ?></td>
      <td><?= $view == 'gpa' ? $r['grade_point'] : $r['total_marks'].'%' ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php else: ?>
  <p style="color:#666;">No results published yet.</p>
  <?php endif; ?>
  <br>
  <a href="result.php" class="btn btn-blue">View Full Result Card</a>
</div>

<?php include '../includes/footer.php'; ?>
