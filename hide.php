<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Hide or show an assessment, or a whole course, for an allocated student on the tutor dashboard.
 *
 * With a cmid the action applies to that assessment; without one it applies
 * to the course, which hides all of its assessments too. Hiding shows a
 * confirmation and warning page first; showing is a direct action guarded by
 * a sesskey. The hidden state is per tutor.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtutor\manager;

require(__DIR__ . '/../../config.php');

$studentid = required_param('studentid', PARAM_INT);
$courseid = required_param('courseid', PARAM_INT);
$cmid = optional_param('cmid', 0, PARAM_INT);
$action = required_param('action', PARAM_ALPHA);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

$context = context_system::instance();
require_login();

$tutorcaps = ['local/edtutor:submit', 'local/edtutor:loginas', 'local/edtutor:setpreferences'];
if (!has_any_capability($tutorcaps, $context)) {
    throw new required_capability_exception($context, 'local/edtutor:submit', 'nopermissions', '');
}

$tutorid = (int)$USER->id;
$dashboardurl = new moodle_url('/local/edtutor/dashboard.php');

// The tutor may only hide assessments and courses for students allocated to them.
if (!manager::is_allocated($tutorid, $studentid)) {
    throw new moodle_exception('error:notallocated', 'local_edtutor');
}

if ($action !== 'hide' && $action !== 'show') {
    throw new moodle_exception('invalidparameter', 'debug');
}

$course = get_course($courseid);
$iscourse = $cmid === 0;
if ($iscourse) {
    // Only a course the student is actively enrolled in can be hidden; showing
    // is always allowed so a stale hidden record can still be cleared.
    $enrolled = array_key_exists($courseid, manager::get_student_courses($studentid));
    if ($course->id == SITEID || ($action === 'hide' && !$enrolled)) {
        throw new moodle_exception('error:invalidcourse', 'local_edtutor');
    }
} else {
    // The assessment must be a real assignment or quiz in the given course.
    $cm = get_coursemodule_from_id('', $cmid, $courseid, false, MUST_EXIST);
    if (!in_array($cm->modname, ['assign', 'quiz'], true)) {
        throw new moodle_exception('error:invalidassignment', 'local_edtutor');
    }
}

// Store the hidden state of the requested assessment or course.
$sethidden = function (bool $hidden) use ($iscourse, $tutorid, $studentid, $courseid, $cmid): void {
    if ($iscourse) {
        manager::set_course_hidden($tutorid, $studentid, $courseid, $hidden);
    } else {
        manager::set_assessment_hidden($tutorid, $studentid, $courseid, $cmid, $hidden);
    }
};

if ($action === 'show') {
    require_sesskey();
    $sethidden(false);
    redirect(
        $dashboardurl,
        get_string($iscourse ? 'courseshown' : 'assessmentshown', 'local_edtutor'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Perform the hide once the tutor has confirmed.
if ($confirm && confirm_sesskey()) {
    $sethidden(true);
    redirect(
        $dashboardurl,
        get_string($iscourse ? 'coursehidden' : 'assessmenthidden', 'local_edtutor'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

$pageparams = [
    'studentid' => $studentid,
    'courseid' => $courseid,
    'action' => 'hide',
];
if (!$iscourse) {
    $pageparams['cmid'] = $cmid;
}
$title = get_string($iscourse ? 'hidecourse' : 'hideassessment', 'local_edtutor');
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/edtutor/hide.php', $pageparams));
$PAGE->set_pagelayout('standard');
$PAGE->set_title($title);
$PAGE->set_heading($title);
$PAGE->navbar->add(get_string('dashboard', 'local_edtutor'), $dashboardurl);
$PAGE->navbar->add($title);

$messagedata = (object)[
    'course' => format_string($course->fullname),
    'student' => manager::name_with_username($studentid),
];
if (!$iscourse) {
    $messagedata->activity = format_string($cm->name);
}

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_edtutor/hide_confirm', [
    'message' => get_string($iscourse ? 'hidecourseconfirm' : 'hideassessmentconfirm', 'local_edtutor', $messagedata),
    'warning' => get_string($iscourse ? 'hidecoursewarning' : 'hideassessmentwarning', 'local_edtutor'),
    'actionurl' => (new moodle_url('/local/edtutor/hide.php'))->out(false),
    'studentid' => $studentid,
    'courseid' => $courseid,
    'cmid' => $cmid,
    'sesskey' => sesskey(),
    'cancelurl' => $dashboardurl->out(false),
]);
echo $OUTPUT->footer();
