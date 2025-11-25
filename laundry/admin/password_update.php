<?php
include '../koneksi.php';

$password = $_POST['password'];

mysqli_query($koneksi,"update admin set password='$password' where");

echo "<script> alert('Password Telah Diubah'); window.location.href='password.php'</script>";
?>
