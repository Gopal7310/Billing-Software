<?php
session_start();

if(!isset($_SESSION['admin_id'])){

header("Location: ../login.php");

exit;

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Restore Database</title>

<link rel="stylesheet" href="../CSS/backup.css">

</head>

<body>

<div class="container">

<h2>Restore Database</h2>

<form
action="restore_process.php"
method="POST"
enctype="multipart/form-data">

<input
type="file"
name="sql_file"
accept=".sql"
required>

<br><br>

<button
type="submit">

Restore Backup

</button>

</form>

</div>

</body>

</html>