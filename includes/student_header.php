<!DOCTYPE html>
<html>
<head>
<title><?= $title ?? 'Student' ?> - Result System</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="wrapper">
  <div class="sidebar">
    <h3>Result System</h3>
    <a href="dashboard.php"      class="<?= $page=='dashboard' ?'active':'' ?>">Dashboard</a>
    <a href="result.php"         class="<?= $page=='result'    ?'active':'' ?>">My Result</a>
    <a href="preference.php"     class="<?= $page=='pref'      ?'active':'' ?>">Preferences</a>
    <a href="change_password.php" class="<?= $page=='password' ?'active':'' ?>">Change Password</a>
    <a href="../logout.php" style="margin-top:20px;color:#f88;">Logout</a>
  </div>
  <div style="flex:1;display:flex;flex-direction:column;">
    <div class="topbar">
      <h2><?= $title ?? 'Dashboard' ?></h2>
      <span style="font-size:13px;color:#666;">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
    </div>
    <div class="content">
