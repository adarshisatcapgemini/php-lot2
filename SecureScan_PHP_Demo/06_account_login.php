<?php
$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';
$sql = "SELECT id FROM users WHERE username = '" . $user . "' AND password = '" . $pass . "'";
$result = mysqli_query($conn, $sql);
