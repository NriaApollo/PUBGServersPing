<?php
// This is a test case to verify the fix for the mktime bug.
// It specifically checks that mktime() without arguments is NOT used.
// It also checks that time() IS used in pages/sendfeedback.php.

$file = 'pages/sendfeedback.php';
$content = file_get_contents($file);

if (strpos($content, 'mktime()') !== false) {
    echo "FAIL: mktime() without arguments found in $file\n";
    exit(1);
}

if (strpos($content, 'time()') === false) {
    echo "FAIL: time() not found in $file\n";
    exit(1);
}

echo "PASS: Bug fixed.\n";
?>
