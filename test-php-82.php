<?php
/*
 * TEMPORARY PHP EXECUTION DIAGNOSTIC FILE
 * DELETE IMMEDIATELY AFTER TESTING
 * 
 * This file verifies that PHP is executing correctly on the live server.
 * It does NOT expose sensitive server information.
 */

header('Content-Type: text/plain; charset=utf-8');

// Simple execution test
echo "PHP_EXECUTION_SUCCESS\n";
echo "PHP_VERSION: " . PHP_VERSION . "\n";
echo "PHP_SAPI: " . php_sapi_name() . "\n";
echo "TIMESTAMP: " . date('Y-m-d H:i:s') . "\n";

// Return exit code 0 (success)
exit(0);
?>
