<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireStudent();
$title = "My Result"; $page = "result";

$uid     = $_SESSION['user_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
$pref    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user_preferences WHERE user_id=$uid"));
$view    = $pref['view_type'] ?? 'gpa';

$res = mysqli_query($conn, "
    SELECT r.*, s.subject_name, s.subject_code, s.credit_hours
    FROM results r JOIN subjects s ON r.subject_id=s.id
    WHERE r.student_id=$uid ORDER BY s.subject_name
");
$rows  = mysqli_fetch_all($res, MYSQLI_ASSOC);
$total = count($rows);
$sumGP = array_sum(array_column($rows,'grade_point'));
$sumMk = array_sum(array_column($rows,'total_marks'));
$gpa   = $total > 0 ? round($sumGP / $total, 2) : 0;
$pct   = $total > 0 ? round($sumMk / $total, 1) : 0;
$fail  = count(array_filter($rows, fn($r) => $r['grade'] == 'F'));
$status= $fail == 0 && $total > 0 ? 'PASS' : 'FAIL';

logActivity($conn, $uid, "Viewed result card");
?>
<?php include '../includes/student_header.php'; ?>

<div class="card no-print" style="margin-bottom:10px;padding:12px 15px;">
  <b>View:</b> &nbsp;
  <a href="preference.php" class="btn btn-<?= $view=='gpa'?'blue':'gray' ?>" style="padding:5px 12px;">GPA</a>
  <a href="preference.php" class="btn btn-<?= $view=='percentage'?'blue':'gray' ?>" style="padding:5px 12px;">Percentage</a>
  &nbsp;&nbsp;
  <button onclick="window.print()" class="btn btn-green">Print Result</button>
</div>

<div class="card">
  <div style="text-align:center;background:#1a3c6e;color:#fff;padding:15px;margin:-20px -20px 20px;border-radius:4px 4px 0 0;">
    <h2 style="font-size:16px;">ACADEMIC RESULT CARD</h2>
    <p style="font-size:12px;opacity:.8;">Automated Result Publication System — result_Bikram</p>
  </div>

  <div class="result-info">
    <div><b>Student Name</b><?= htmlspecialchars($student['full_name']) ?></div>
    <div><b>Roll Number</b><?= htmlspecialchars($student['roll_number']) ?></div>
    <div><b>Semester</b><?= $student['semester'] ?></div>
    <?php if ($total): ?><div><b>Academic Year</b><?= htmlspecialchars($rows[0]['academic_year']) ?></div><?php endif; ?>
    <div><b>Status</b><?= $status ?></div>
  </div>

  <?php if ($rows): ?>
  <table>
    <tr>
      <th>#</th><th>Code</th><th>Subject</th><th>Internal</th><th>External</th>
      <th>Total</th><th>Grade</th>
      <th><?= $view == 'gpa' ? 'Grade Point' : 'Percentage' ?></th>
      <th>Remarks</th>
    </tr>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?= htmlspecialchars($r['subject_code']) ?></td>
      <td><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= $r['internal_marks'] ?></td>
      <td><?= $r['external_marks'] ?></td>
      <td><b><?= $r['total_marks'] ?></b></td>
      <td><b><?= $r['grade'] ?></b></td>
      <td><?= $view == 'gpa' ? $r['grade_point'] : $r['total_marks'].'%' ?></td>
      <td><?= $r['grade'] == 'F' ? 'Fail' : 'Pass' ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <div class="summary-box">
    <div><p>Total Subjects</p><h3><?= $total ?></h3></div>
    <div><p>GPA (4.0 Scale)</p><h3><?= $gpa ?></h3></div>
    <div><p>Percentage</p><h3><?= $pct ?>%</h3></div>
    <div><p>Result</p><h3><?= $status ?></h3></div>
  </div>

  <p style="font-size:11px;color:#999;margin-top:10px;">
    Grading: A+(≥90)=4.0 | A(80)=3.7 | B+(70)=3.3 | B(60)=3.0 | C+(50)=2.7 | C(40)=2.3 | D(32)=1.7 | F=0.0
  </p>
  <?php else: ?>
  <p style="color:#666;">No results available.</p>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
