<?php
// Test cases: a page with login and sesskey checks.
// No finding is expected in this file: any finding fails the test.

require_once(__DIR__ . '/../../config.php');
$id = required_param('id', PARAM_INT);
require_login();
require_sesskey();
$DB->delete_records('block_test', ['id' => $id]);
