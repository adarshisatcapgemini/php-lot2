<?php
$region = $_GET['region'] ?? '';
$sql = "SELECT * FROM sales WHERE region = '" . $region . "'";
$result = mysqli_query($conn, $sql);
