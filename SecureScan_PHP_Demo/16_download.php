<?php
$document = $_GET['document'] ?? '';
$path = 'exports/' . $document;
header('Content-Disposition: attachment; filename="' . basename($document) . '"');
readfile($path);
