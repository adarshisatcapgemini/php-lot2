<?php
$name = $_POST['name'] ?? '';
$id = $_POST['id'] ?? '';
$sql = "UPDATE profiles SET display_name = '" . $name . "' WHERE id = " . $id;
$result = mysqli_query($conn, $sql);
