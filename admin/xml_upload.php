<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "XML Upload"; $page = "xml";
$msg = "";

if (isset($_POST['upload']) && isset($_FILES['xml_file'])) {
    $file = $_FILES['xml_file'];
    if ($file['error'] == 0 && pathinfo($file['name'], PATHINFO_EXTENSION) == 'xml') {
        $xml = simplexml_load_file($file['tmp_name']);
        if ($xml) {
            $count = 0;
            foreach ($xml->student as $student) {
                $roll = (string)$student->roll_number;
                $res  = mysqli_query($conn, "SELECT id FROM users WHERE roll_number='$roll'");
                $u    = mysqli_fetch_assoc($res);
                if (!$u) continue;
                $uid = $u['id'];

                foreach ($student->subject as $subj) {
                    $code = mysqli_real_escape_string($conn, (string)$subj->code);
                    $int  = (float)$subj->internal;
                    $ext  = (float)$subj->external;
                    $sem  = (int)$subj->semester;
                    $ay   = mysqli_real_escape_string($conn, (string)$subj->academic_year ?: '2025/2026');
                    $total= $int + $ext;
                    list($grade, $gp) = getGrade($total);

                    $sres = mysqli_query($conn, "SELECT id FROM subjects WHERE subject_code='$code'");
                    $s    = mysqli_fetch_assoc($sres);
                    if (!$s) continue;
                    $sid  = $s['id'];

                    mysqli_query($conn, "
                        INSERT INTO results (student_id,subject_id,internal_marks,external_marks,total_marks,grade,grade_point,semester,academic_year)
                        VALUES ($uid,$sid,$int,$ext,$total,'$grade',$gp,$sem,'$ay')
                        ON DUPLICATE KEY UPDATE
                          internal_marks=$int, external_marks=$ext, total_marks=$total,
                          grade='$grade', grade_point=$gp
                    ");
                    $count++;
                }
            }
            $fname = mysqli_real_escape_string($conn, $file['name']);
            mysqli_query($conn, "INSERT INTO xml_uploads (filename,uploaded_by,records_imported,status) VALUES ('$fname',{$_SESSION['user_id']},$count,'success')");
            logActivity($conn, $_SESSION['user_id'], "XML uploaded: $fname, $count records");
            $msg = "<p class='msg-success'>Import complete! $count records imported.</p>";
        } else {
            $msg = "<p class='msg-error'>Invalid XML file.</p>";
        }
    } else {
        $msg = "<p class='msg-error'>Please upload a .xml file.</p>";
    }
}

$uploads = mysqli_query($conn, "SELECT xu.*, u.full_name FROM xml_uploads xu LEFT JOIN users u ON xu.uploaded_by=u.id ORDER BY xu.created_at DESC LIMIT 10");
?>
<?php include '../includes/admin_header.php'; ?>
<?= $msg ?>

<div class="card">
  <h3>Upload Result XML</h3>
  <p style="font-size:13px;color:#666;margin-bottom:15px;">
    XML Format: &lt;results&gt;&lt;student&gt;&lt;roll_number&gt;BCA-001&lt;/roll_number&gt;&lt;subject&gt;&lt;code&gt;CS301&lt;/code&gt;&lt;internal&gt;32&lt;/internal&gt;&lt;external&gt;55&lt;/external&gt;&lt;semester&gt;3&lt;/semester&gt;&lt;/subject&gt;&lt;/student&gt;&lt;/results&gt;
  </p>
  <form method="POST" enctype="multipart/form-data">
    <label>Select XML File</label>
    <input type="file" name="xml_file" accept=".xml" required style="margin-bottom:12px;">
    <button type="submit" name="upload" class="btn btn-blue">Upload & Import</button>
  </form>
</div>

<div class="card">
  <h3>Upload History</h3>
  <table>
    <tr><th>File</th><th>Uploaded By</th><th>Records</th><th>Status</th><th>Date</th></tr>
    <?php while ($u = mysqli_fetch_assoc($uploads)): ?>
    <tr>
      <td><?= htmlspecialchars($u['filename']) ?></td>
      <td><?= htmlspecialchars($u['full_name'] ?? 'Admin') ?></td>
      <td><?= $u['records_imported'] ?></td>
      <td><?= $u['status'] ?></td>
      <td><?= $u['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
