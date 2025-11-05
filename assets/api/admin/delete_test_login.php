<?php
// Clean up test files
if (file_exists('test_login.php')) {
    unlink('test_login.php');
}
if (file_exists('delete_test_login.php')) {
    unlink('delete_test_login.php');
}
echo json_encode(['success' => true]);
?>
