<?php
// DEMO ONLY: intentionally omits extension, type and content checks.
if (isset($_FILES['upload'])) {
    move_uploaded_file($_FILES['upload']['tmp_name'], 'uploads/' . basename($_FILES['upload']['name']));
}
echo 'Uploaded by: ' . ($_POST['username'] ?? 'anonymous');
