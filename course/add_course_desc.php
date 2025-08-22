<?php
// add_edma_block.php
require_once(__DIR__ . '/../config.php');
require_once($CFG->libdir . '/blocklib.php');

require_login();
require_capability('moodle/site:config', context_system::instance());

global $DB;

// Tìm tất cả course context
$sql = "SELECT c.id AS courseid, c.fullname, ctx.id AS contextid
        FROM {course} c
        JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = 50";
$courses = $DB->get_records_sql($sql);

foreach ($courses as $course) {
    // Check xem block đã có chưa
    $exists = $DB->record_exists('block_instances', [
        'blockname'       => 'edma_course_desc',
        'parentcontextid' => $course->contextid
    ]);

    if ($exists) {
        echo "✔ Course '{$course->fullname}' (ID={$course->courseid}) đã có block.\n";
        continue;
    }

    $now = time();
    // Thêm block vào course
    $instance = new stdClass();
    $instance->blockname       = 'edma_course_desc';
    $instance->parentcontextid = $course->contextid;
    $instance->showinsubcontexts = 0;
    $instance->pagetypepattern = 'course-view-*';
    $instance->subpagepattern  = '';
    $instance->defaultregion   = 'above-content';
    $instance->defaultweight   = 0;
    $instance->configdata      = '';
    $instance->timecreated      = $now;
    $instance->timemodified     = $now;

    $DB->insert_record('block_instances', $instance);

    echo "➕ Đã thêm block vào course '{$course->fullname}' (ID={$course->courseid}).\n";
}

echo "\nDone!\n";
