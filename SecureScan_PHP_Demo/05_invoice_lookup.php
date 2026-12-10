<?php
$invoice = $_GET['invoice'] ?? '';
$sql = "SELECT * FROM invoices WHERE invoice_no = '" . $invoice . "'";
$result = mysqli_query($conn, $sql);
