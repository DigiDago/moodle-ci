<?php
// Test cases: a CLI script.
// No finding is expected in this file: any finding fails the test.

define('CLI_SCRIPT', true);
require(__DIR__ . '/../../../config.php');
$DB->delete_records('block_test');
