<?php
$ticket = $_POST['ticket_id'] ?? '';
$sql = "DELETE FROM tickets WHERE id = " . $ticket;
$result = mysqli_query($conn, $sql);
