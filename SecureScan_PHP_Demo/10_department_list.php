<?php
$dept = $_GET['department'] ?? '';
$sql = "SELECT * FROM staff WHERE department = '" . $dept . "'";
$rows = $pdo->query($sql);
