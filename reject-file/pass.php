<?php
$hashedPassword = password_hash("admin1234", PASSWORD_DEFAULT);
echo $hashedPassword; // Ganti admin_password dengan password yang diinginkan

?>