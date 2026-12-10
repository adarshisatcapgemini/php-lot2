<?php
$password = $_POST['new_password'] ?? '';
$hash = md5($password);
error_log('Password reset requested with password: ' . $password);
