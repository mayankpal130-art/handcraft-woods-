<?php
if (file_exists('verify_admin.php')) {
    unlink('verify_admin.php');
}
if (file_exists('delete_verify.php')) {
    unlink('delete_verify.php');
}
echo json_encode(['success' => true]);
?>
