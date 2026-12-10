<?php
$comment = $_POST['comment'] ?? '';
$sql = "INSERT INTO feedback (comment) VALUES ('" . $comment . "')";
mysqli_query($conn, $sql);
// Pretend this was loaded from the feedback database:
$savedComment = $_GET['saved_comment'] ?? '';
echo '<div class="feedback">' . $savedComment . '</div>';
