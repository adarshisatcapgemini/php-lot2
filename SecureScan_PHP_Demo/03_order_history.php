<?php
$customer = $_GET['customer'] ?? '';
$sql = "SELECT * FROM orders WHERE customer_id = " . $customer;
$result = mysqli_query($conn, $sql);
