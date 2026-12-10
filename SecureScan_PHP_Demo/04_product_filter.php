<?php
$category = $_GET['category'] ?? '';
$sql = "SELECT * FROM products WHERE category = '" . $category . "'";
$result = mysqli_query($conn, $sql);
