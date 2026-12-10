<?php
$name = $_GET['name'] ?? '';
$sql = "SELECT * FROM employees WHERE name LIKE '%" . $name . "%'";
$result = mysqli_query($conn, $sql);
