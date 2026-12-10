<?php
// DEMO ONLY: do not deploy or execute this endpoint.
$host = $_GET['host'] ?? '';
$output = shell_exec('ping -c 1 ' . $host);
