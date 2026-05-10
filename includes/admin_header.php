<!DOCTYPE html>
<html>
<head>
<title><?= $title ?? 'Admin' ?> - Result System</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="wrapper">
  <div class="sidebar">
    <h3>Result System</h3>
    <a href="dashboard.php"  class="<?= $page=='dashboard' ?'active':'' ?>">Dashboard</a>
    <a href="students.php"   class="<?= $page=='students'  ?'active':'' ?>">Students</a>
    <a href="subjects.php"   class="<?= $page=='subjects'  ?'active':'' ?>">Subjects</a>
    <a href="marks.php"      class="<?= $page=='marks'     ?'active':'' ?>">Marks</a>
    <a href="xml_upload.php" class="<?= $page=='xml'       ?'active':'' ?>">XML Upload</a>
    <a href="activity_log.php" class="<?= $page=='log'     ?'active':'' ?>">Activity Log</a>
    <a href="search.php"     class="<?= $page=='search'    ?'active':'' ?>">Search</a>
    <a href="settings.php"   class="<?= $page=='settings'  ?'active':'' ?>">Settings</a>
    <a href="../logout.php" style="margin-top:20px;color:#f88;">Logout</a>
  </div>
  <div style="flex:1;display:flex;flex-direction:column;">
    <div class="topbar">
      <h2><?= $title ?? 'Dashboard' ?></h2>
      <span style="font-size:13px;color:#666;">Welcome, <?= htmlspecialchars($_SESSION['name']) ?> (Admin)</span>
    </div>
    <div class="content">
