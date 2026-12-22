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

namespace local_edtutor;

use core\message\message;

/**
 * Sends notifications to the education tutor support staff.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class notification {
    /**
     * Notify support staff that a submission needs to be completed manually.
     *
     * Recipients are the users holding local/edtutor:receiveescalations and
     * local/edtutor:processsubmissions in the system context (the "Education tutor
     * support" role). Each can turn the notification off in their notification preferences.
     *
     * @param submission $submission The escalated submission record.
     */
    public static function notify_escalation(submission $submission): void {
        global $DB;

        $recipients = manager::get_escalation_recipient_userids();
        if (empty($recipients)) {
            return;
        }

        $course = $DB->get_record('course', ['id' => $submission->get('courseid')], 'id, fullname');
        $cm = get_coursemodule_from_id('assign', $submission->get('cmid'), 0, false, IGNORE_MISSING);
        $url = new \moodle_url('/local/edtutor/view.php', ['id' => $submission->get('id')]);

        $studentname = manager::name_with_username($submission->get('studentid'));
        $assignmentname = $cm ? format_string($cm->name) : '';
        $coursename = $course ? format_string($course->fullname) : '';
        $reason = (string)$submission->get('failurereason');

        $a = (object)[
            'student' => $studentname,
            'tutor' => manager::name_with_username($submission->get('tutorid')),
            'assignment' => $assignmentname,
            'course' => $coursename,
            'reason' => $reason,
            'url' => $url->out(false),
        ];

        // The HTML body uses the same string, with the student, assignment and course linked.
        $studenturl = new \moodle_url('/user/view.php', [
            'id' => $submission->get('studentid'),
            'course' => $course ? $course->id : SITEID,
        ]);
        $ahtml = (object)[
            'student' => \html_writer::link($studenturl, s($studentname)),
            'tutor' => s($a->tutor),
            'assignment' => $cm
                ? \html_writer::link(new \moodle_url('/mod/assign/view.php', ['id' => $cm->id]), $assignmentname)
                : '',
            'course' => $course
                ? \html_writer::link(new \moodle_url('/course/view.php', ['id' => $course->id]), $coursename)
                : '',
            'reason' => s($reason),
            'url' => \html_writer::link($url, $url->out()),
        ];

        $subject = get_string('escalation_subject', 'local_edtutor', $a);
        $body = get_string('escalation_body', 'local_edtutor', $a);
        $bodyhtml = text_to_html(get_string('escalation_body', 'local_edtutor', $ahtml));
        $small = get_string('escalation_small', 'local_edtutor', $a);

        foreach ($recipients as $userid) {
            $message = new message();
            $message->component = 'local_edtutor';
            $message->name = 'escalation';
            $message->userfrom = \core_user::get_noreply_user();
            $message->userto = $userid;
            $message->subject = $subject;
            $message->fullmessage = $body;
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = $bodyhtml;
            $message->smallmessage = $small;
            $message->notification = 1;
            $message->courseid = $course ? $course->id : SITEID;
            $message->contexturl = $url->out(false);
            $message->contexturlname = get_string('viewsubmission', 'local_edtutor');
            message_send($message);
        }
    }
}
