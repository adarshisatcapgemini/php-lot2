<?php
// DEMO ONLY: untrusted customer ID is concatenated into SQL.
$id = $_GET['customer_id'] ?? '';
$sql = "SELECT * FROM customers WHERE id = '" . $id . "'";
$result = mysqli_query($conn, $sql);
