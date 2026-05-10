<?php
$conn = mysqli_connect("localhost","root","","");
if (!$conn) die("MySQL not running. Start XAMPP first.");

$sql = file_get_contents("setup.sql");
$queries = array_filter(array_map('trim', explode(';', $sql)));
foreach ($queries as $q) {
    if ($q) mysqli_query($conn, $q);
}
echo "<h2 style='font-family:Arial;color:green;padding:20px;'>
Database <b>result_Bikram</b> created successfully!<br><br>
<b>Logins:</b><br>
Admin: admin / password<br>
Student: bikram001 / password<br><br>
student:Bikash005 / password<br><br>
<a href='index.php' style='color:#1a3c6e;'>Go to Login Page</a>
</h2>";
?>
