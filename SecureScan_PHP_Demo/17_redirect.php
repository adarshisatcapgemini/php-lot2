<?php
$next = $_GET['next'] ?? '/home';
header('Location: ' . $next);
exit;
