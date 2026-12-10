<?php
// DEMO ONLY: untrusted filename reaches a shell command.
$filename = $_POST['filename'] ?? '';
exec('ls ' . $filename, $output);
