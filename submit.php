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
 * Submit work on behalf of an allocated student.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtutor\manager;
use local_edtutor\submission;
use local_edtutor\submission_service;
use local_edtutor\form\submission_form;

require(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/formslib.php');

$studentid = optional_param('studentid', 0, PARAM_INT);
$courseid = optional_param('courseid', 0, PARAM_INT);
$cmid = optional_param('cmid', 0, PARAM_INT);

$context = context_system::instance();
require_login();
require_capability('local/edtutor:submit', $context);

$tutorid = (int)$USER->id;
$baseurl = new moodle_url('/local/edtutor/submit.php');

$PAGE->set_context($context);
$PAGE->set_url($baseurl);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('submitonbehalf', 'local_edtutor'));
$PAGE->set_heading(get_string('submitonbehalf', 'local_edtutor'));
$PAGE->navbar->add(get_string('tutorarea', 'local_edtutor'), new moodle_url('/local/edtutor/index.php'));
$PAGE->navbar->add(get_string('submitonbehalf', 'local_edtutor'));

$students = manager::get_allocated_students($tutorid);

// Pre-fill from a course (e.g. the user-menu "Submit on behalf" link). When the
// tutor has a single allocated student in that course, pre-select them too.
if ($courseid && !$studentid) {
    $coursestudents = manager::get_allocated_students_in_course($tutorid, $courseid);
    if (count($coursestudents) === 1) {
        $studentid = (int)array_key_first($coursestudents);
    }
}

// Validate any selections that were already made.
if ($studentid && !isset($students[$studentid])) {
    throw new moodle_exception('error:notallocated', 'local_edtutor');
}
$courses = $studentid ? manager::get_student_courses($studentid) : [];
// Drop a pre-filled or carried-over course the selected student is not enrolled
// in (e.g. after switching students); the tutor can pick another.
if ($studentid && $courseid && !isset($courses[$courseid])) {
    $courseid = 0;
}
$assigns = $courseid ? manager::get_course_assignments($courseid) : [];
if ($cmid && !isset($assigns[$cmid])) {
    throw new moodle_exception('error:invalidassignment', 'local_edtutor');
}

// The student's status on each assignment in the chosen course, used to
// group the assignment choices and for the upload card. A visible grade means
// the work was handed in, possibly by some other means, so it is never
// overdue or not submitted (as on the dashboard). Work already handed in
// through this page and waiting for support staff is pending, unless Moodle
// shows it submitted or graded since. Assessments the tutor has hidden on
// their dashboard are listed last whatever their status. Only work the
// student has not submitted (overdue or not submitted) can be submitted on
// their behalf; hidden assessments included.
$assignstatus = [];
if ($studentid && $courseid && $assigns) {
    require_once($CFG->dirroot . '/mod/assign/locallib.php');
    $pending = manager::get_pending_submissions([$studentid], $courseid);
    $hidden = manager::get_hidden_assessments($tutorid);
    foreach ($assigns as $acmid => $acm) {
        $astatus = manager::get_assignment_status(new assign($acm->context, $acm, $acm->get_course()), $studentid);
        $astatus->gradetext = manager::get_visible_grades($acm, [$studentid])[$studentid] ?? '';
        $astatus->pending = $pending[$studentid . '-' . $acmid] ?? null;
        $astatus->hidden = isset($hidden[$studentid . '-' . $acmid]);
        if ($astatus->gradetext !== '') {
            $astatus->state = 'graded';
        } else if ($astatus->submitted) {
            $astatus->state = 'submitted';
        } else if ($astatus->pending) {
            $astatus->state = 'pending';
        } else if ($astatus->overdue) {
            $astatus->state = 'overdue';
        } else {
            $astatus->state = 'notsubmitted';
        }
        $astatus->group = $astatus->hidden ? 'hidden' : $astatus->state;
        $astatus->selectable = in_array($astatus->state, ['overdue', 'notsubmitted']);
        $assignstatus[$acmid] = $astatus;
    }
}

// Build and process the submission form before any output (so redirects work cleanly).
// A submitted, graded or pending assignment gets no form, so nothing can be
// posted for it either.
$form = null;
$types = null;
if ($studentid && $courseid && $cmid && $assignstatus[$cmid]->selectable) {
    $cm = $assigns[$cmid];
    $types = submission_service::enabled_submission_types($cm);

    $formdata = ['studentid' => $studentid, 'cmid' => $cmid];
    if ($types->fileenabled) {
        $filecontext = context_system::instance();
        $draftitemid = file_get_submitted_draft_itemid('submissionfiles');
        file_prepare_draft_area(
            $draftitemid,
            $filecontext->id,
            submission::FILE_COMPONENT,
            submission::FILE_AREA,
            null,
            $types->fileoptions
        );
        $formdata['submissionfiles'] = $draftitemid;
    }

    $actionurl = new moodle_url($baseurl, ['studentid' => $studentid, 'courseid' => $courseid, 'cmid' => $cmid]);
    $form = new submission_form($actionurl, ['studentid' => $studentid, 'cmid' => $cmid, 'types' => $types]);
    $form->set_data($formdata);

    if ($form->is_cancelled()) {
        redirect(new moodle_url('/local/edtutor/index.php'));
    } else if ($data = $form->get_data()) {
        $submission = submission_service::create_and_submit($studentid, $cm, $data, $tutorid);
        $viewurl = new moodle_url('/local/edtutor/view.php', ['id' => $submission->get('id')]);
        if ($submission->get('status') == submission::STATUS_SUBMITTED_AUTO) {
            $studentname = manager::name_with_username($submission->get('studentid'));
            redirect(
                $viewurl,
                get_string('outcome_submitted', 'local_edtutor', $studentname),
                null,
                \core\output\notification::NOTIFY_SUCCESS
            );
        }
        redirect(
            $viewurl,
            get_string('outcome_escalated', 'local_edtutor', $submission->get('failurereason')),
            null,
            \core\output\notification::NOTIFY_WARNING
        );
    }
}

echo $OUTPUT->header();

if (empty($students)) {
    echo $OUTPUT->notification(get_string('nostudentsallocated', 'local_edtutor'), 'info');
    echo $OUTPUT->footer();
    die;
}

// Render one step's auto-submitting select: $url carries the earlier choices.
$renderselect = function (moodle_url $url, string $name, array $options, int $selected, string $label) use ($OUTPUT): string {
    $select = new single_select($url, $name, $options, $selected);
    $select->label = $label;
    $select->class = 'singleselect local_edtutor-select';
    return $OUTPUT->render($select);
};

$steps = [];

// Step 1: choose the student. A pre-filled course is carried through so it
// survives changing the student.
$studentoptions = [];
foreach ($students as $sid => $user) {
    $studentoptions[$sid] = fullname($user) . ' (' . $user->username . ')';
}
$studenturl = $courseid ? new moodle_url($baseurl, ['courseid' => $courseid]) : $baseurl;
$steps[] = [
    'label' => get_string('selectstudent', 'local_edtutor'),
    'complete' => (bool)$studentid,
    'selecthtml' => $renderselect(
        $studenturl,
        'studentid',
        $studentoptions,
        $studentid,
        get_string('selectstudent', 'local_edtutor')
    ),
];

// Step 2: choose the course.
$step = ['label' => get_string('selectcourse', 'local_edtutor'), 'complete' => $studentid && $courseid];
if (!$studentid) {
    $step['hint'] = get_string('choosestudentfirst', 'local_edtutor');
} else if (empty($courses)) {
    $step['message'] = get_string('nocoursesforstudent', 'local_edtutor');
} else {
    $courseoptions = [];
    foreach ($courses as $cid => $course) {
        $courseoptions[$cid] = format_string($course->fullname) . ' (' . format_string($course->shortname) . ')';
    }
    $step['selecthtml'] = $renderselect(
        new moodle_url($baseurl, ['studentid' => $studentid]),
        'courseid',
        $courseoptions,
        $courseid,
        get_string('selectcourse', 'local_edtutor')
    );
}
$steps[] = $step;

// Step 3: choose the assignment.
$step = ['label' => get_string('selectassignment', 'local_edtutor'), 'complete' => (bool)$form];
if (!$studentid || !$courseid) {
    $step['hint'] = get_string('choosecoursefirst', 'local_edtutor');
} else if (empty($assigns)) {
    $step['message'] = get_string('noassignmentsincourse', 'local_edtutor');
} else {
    // Group the assignments by the student's status on each, most urgent
    // first, ordered by due date within a group (no due date last). Only work
    // still outstanding can be chosen, and only it shows its due date; the
    // rest is listed but disabled.
    $groups = array_fill_keys(['overdue', 'notsubmitted', 'pending', 'submitted', 'graded', 'hidden'], []);
    foreach ($assignstatus as $acmid => $astatus) {
        $groups[$astatus->group][$acmid] = $astatus;
    }
    $grouplabels = [
        'pending' => get_string('status_escalated', 'local_edtutor'),
        'hidden' => get_string('hiddenondashboard', 'local_edtutor'),
    ];
    $selectgroups = [];
    foreach ($groups as $group => $members) {
        if (!$members) {
            continue;
        }
        uasort($members, fn($a, $b) => ($a->duedate ?: PHP_INT_MAX) <=> ($b->duedate ?: PHP_INT_MAX));
        $groupoptions = [];
        foreach ($members as $acmid => $astatus) {
            $name = $assigns[$acmid]->get_formatted_name();
            if ($astatus->duedate && $astatus->selectable) {
                $name = get_string('assignmentoptiondue', 'local_edtutor', (object)[
                    'name' => $name,
                    'date' => userdate($astatus->duedate, get_string('strftimedate', 'langconfig')),
                ]);
            }
            $groupoptions[] = [
                'value' => $acmid,
                'name' => $name,
                'selected' => $acmid === $cmid,
                'disabled' => !$astatus->selectable,
            ];
        }
        $selectgroups[] = [
            'label' => $grouplabels[$group] ?? get_string($group, 'local_edtutor'),
            'options' => $groupoptions,
        ];
    }
    $step['selecthtml'] = $OUTPUT->render_from_template('local_edtutor/submit_select', [
        'action' => $baseurl->out(false),
        'formid' => html_writer::random_id('single_select_f'),
        'id' => html_writer::random_id('single_select'),
        'name' => 'cmid',
        'label' => get_string('selectassignment', 'local_edtutor'),
        'params' => [
            ['name' => 'studentid', 'value' => $studentid],
            ['name' => 'courseid', 'value' => $courseid],
        ],
        'hasselected' => isset($assigns[$cmid]),
        'groups' => $selectgroups,
    ]);
}
$steps[] = $step;

// Number the steps and mark the first unfinished one with a choice to make.
$currentset = false;
foreach ($steps as $i => $step) {
    $steps[$i] += ['selecthtml' => '', 'message' => '', 'hint' => ''];
    $steps[$i]['number'] = $i + 1;
    $steps[$i]['current'] = !$currentset && !$step['complete'] && empty($step['hint']);
    $currentset = $currentset || $steps[$i]['current'];
}

// Step 4: the upload form, with the student's status on the assignment. An
// assignment that cannot be submitted on the student's behalf (reached by an
// old link, say) shows its status and why instead of the form.
$upload = null;
if ($studentid && $courseid && isset($assigns[$cmid])) {
    $cm = $assigns[$cmid];
    $status = $assignstatus[$cmid];
    $complete = in_array($status->state, ['graded', 'submitted', 'pending']);
    // Explain why the work was already handed in and is waiting for support
    // staff, linking to it for the tutor who made it or anyone who processes the queue.
    $pendingwarning = '';
    $pendingurl = '';
    $notice = '';
    if (in_array($status->state, ['submitted', 'graded'])) {
        $notice = get_string('alreadysubmittednotice', 'local_edtutor');
    } else if ($status->state === 'pending') {
        $pendingwarning = get_string('pendingsubmissionwarning', 'local_edtutor', (object)[
            'date' => userdate($status->pending->get('timecreated')),
            'tutor' => manager::name_with_username($status->pending->get('tutorid')),
        ]);
        if ((int)$status->pending->get('tutorid') === $tutorid || manager::can_process($tutorid, $context)) {
            $pendingurl = (new moodle_url('/local/edtutor/view.php', ['id' => $status->pending->get('id')]))->out(false);
        }
    }
    $upload = [
        'assignmentname' => $cm->get_formatted_name(),
        'studentname' => $studentoptions[$studentid],
        'coursename' => format_string($courses[$courseid]->fullname),
        'status' => [
            'submitted' => $status->submitted,
            'complete' => $complete,
            'hasduedate' => $status->duedate > 0,
            'duedate' => $status->duedate > 0 ? userdate($status->duedate) : '',
            'extension' => $status->extension,
            'overdue' => $status->state === 'overdue',
            'pending' => $status->state === 'pending',
            'hasgrade' => $status->gradetext !== '',
            'gradetext' => $status->gradetext,
        ],
        'hidden' => $status->hidden,
        'pendingwarning' => $pendingwarning,
        'pendingurl' => $pendingurl,
        'notice' => $notice,
        // Flag any enabled submission type the tutor cannot fill in here.
        'unsupported' => $form ? array_map(
            fn($typename) => get_string('unsupportedsubmissiontype', 'local_edtutor', $typename),
            array_values($types->unsupported)
        ) : [],
        'formhtml' => $form ? $form->render() : '',
    ];
}

echo $OUTPUT->render_from_template('local_edtutor/submit_page', [
    'steps' => $steps,
    'hasupload' => !empty($upload),
    'upload' => $upload,
]);

echo $OUTPUT->footer();
