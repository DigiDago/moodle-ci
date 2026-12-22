<?php
// Test cases for the Moodle Semgrep rules.

// ruleid: moodle-missing-login
require(__DIR__ . '/../../config.php');

// ok: moodle-sql-injection
$id = required_param('id', PARAM_INT);
$name = optional_param('name', '', PARAM_TEXT);
$sort = optional_param('sort', 'name', PARAM_ALPHA);
// ruleid: moodle-param-raw
$html = optional_param('html', '', PARAM_RAW);
// ruleid: moodle-param-raw
$raw = optional_param('raw', '', PARAM_RAW_TRIMMED);

// ok: moodle-sql-injection
$DB->get_records_sql("SELECT * FROM {user} WHERE id = $id");
// ok: moodle-sql-injection
$DB->get_records_sql("SELECT * FROM {user} ORDER BY $sort");
// ok: moodle-sql-injection
$DB->get_records_sql('SELECT * FROM {user} WHERE firstname = :name', ['name' => $name]);
// ruleid: moodle-sql-injection
$DB->get_records_sql("SELECT * FROM {user} WHERE firstname = '$name'");
$where = "lastname = '" . $name . "'";
// ruleid: moodle-sql-injection
$DB->get_records_select('user', $where);
// ok: moodle-sql-injection
[$insql, $params] = $DB->get_in_or_equal(explode(',', $name));
$DB->get_records_select('user', "id $insql", $params);

// ok: moodle-xss
echo s($html);
// ok: moodle-xss
echo format_text($html, FORMAT_HTML);
// ok: moodle-xss
echo $name;
// ruleid: moodle-xss
echo $html;
// ruleid: moodle-xss
echo html_writer::div($html, 'box');

// ruleid: moodle-superglobal
$value = $_GET['value'];

// ruleid: moodle-code-execution
eval($value);
// ruleid: moodle-unserialize
$data = unserialize($value);
// ok: moodle-unserialize
$data = unserialize($value, ['allowed_classes' => false]);
// ruleid: moodle-command-execution
exec('ls ' . escapeshellarg($value));

// ruleid: moodle-missing-sesskey
$DB->delete_records('block_test', ['id' => $id]);

if (confirm_sesskey()) {
    // ok: moodle-missing-sesskey
    $DB->delete_records('block_test', ['id' => $id]);
}

if ($data = $mform->get_data()) {
    // ok: moodle-missing-sesskey
    $DB->update_record('block_test', $data);
}

function block_test_delete(int $id): void {
    global $DB;
    // ok: moodle-missing-sesskey
    $DB->delete_records('block_test', ['id' => $id]);
}
