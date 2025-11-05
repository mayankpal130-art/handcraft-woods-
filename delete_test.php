<?php
// Clean up test files
if (file_exists('test_final.php')) {
    unlink('test_final.php');
}
if (file_exists('delete_test.php')) {
    unlink('delete_test.php');
}
echo json_encode(['success' => true]);
?>
