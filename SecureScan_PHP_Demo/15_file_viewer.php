<?php
$file = $_GET['file'] ?? 'help.txt';
$content = file_get_contents('documents/' . $file);
include('templates/' . ($_GET['page'] ?? 'home.php'));
