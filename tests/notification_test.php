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

/**
 * Tests for the escalation notification.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_edtutor\notification
 * @covers \local_edtutor\manager::get_escalation_recipient_userids
 */
final class notification_test extends \advanced_testcase {
    /**
     * Only holders of the education tutor support role are notified.
     *
     * Education tutor managers can process submissions but are not notified, and
     * site admins are not notified even though they have every capability.
     */
    public function test_notifies_support_role_only(): void {
        $this->resetAfterTest();
        $this->preventResetByRollback();

        $support = $this->create_user_with_role('edtutorsupport');
        $this->create_user_with_role('edtutormanager');
        $this->getDataGenerator()->create_user();

        $this->assertSame([(int)$support->id], manager::get_escalation_recipient_userids());

        $sink = $this->redirectMessages();
        notification::notify_escalation($this->create_escalated_submission());
        $messages = $sink->get_messages_by_component_and_type('local_edtutor', 'escalation');
        $sink->close();

        $this->assertCount(1, $messages);
        $this->assertEquals($support->id, reset($messages)->useridto);
    }

    /**
     * The HTML body links to the student's course profile, the assignment and the course.
     */
    public function test_html_body_links(): void {
        $this->resetAfterTest();
        $this->preventResetByRollback();

        $this->create_user_with_role('edtutorsupport');
        $submission = $this->create_escalated_submission();

        $sink = $this->redirectMessages();
        notification::notify_escalation($submission);
        $messages = $sink->get_messages_by_component_and_type('local_edtutor', 'escalation');
        $sink->close();

        $this->assertCount(1, $messages);
        $html = reset($messages)->fullmessagehtml;

        $links = [
            new \moodle_url('/user/view.php', [
                'id' => $submission->get('studentid'),
                'course' => $submission->get('courseid'),
            ]),
            new \moodle_url('/mod/assign/view.php', ['id' => $submission->get('cmid')]),
            new \moodle_url('/course/view.php', ['id' => $submission->get('courseid')]),
            new \moodle_url('/local/edtutor/view.php', ['id' => $submission->get('id')]),
        ];
        foreach ($links as $link) {
            $this->assertStringContainsString('href="' . $link->out() . '"', $html);
        }
    }

    /**
     * Receiving the notification also requires being able to process the submission.
     */
    public function test_requires_processsubmissions(): void {
        $this->resetAfterTest();

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('local/edtutor:receiveescalations', CAP_ALLOW, $roleid, \context_system::instance()->id);
        $user = $this->getDataGenerator()->create_user();
        role_assign($roleid, $user->id, \context_system::instance());

        $this->assertSame([], manager::get_escalation_recipient_userids());
    }

    /**
     * Nobody is notified when no user holds the support role.
     */
    public function test_no_processors(): void {
        $this->resetAfterTest();
        $this->preventResetByRollback();

        $sink = $this->redirectMessages();
        notification::notify_escalation($this->create_escalated_submission());
        $this->assertSame(0, $sink->count());
        $sink->close();
    }

    /**
     * The message provider is offered only to the support role and can be turned off.
     */
    public function test_provider_is_optional_for_support(): void {
        $this->resetAfterTest();

        $support = $this->create_user_with_role('edtutorsupport');
        $other = $this->create_user_with_role('edtutormanager');

        $providernames = fn(\stdClass $user) => array_map(
            fn($provider) => $provider->component . '/' . $provider->name,
            message_get_providers_for_user($user->id)
        );
        $this->assertContains('local_edtutor/escalation', $providernames($support));
        $this->assertNotContains('local_edtutor/escalation', $providernames($other));

        // Not forced on, so the user may switch it off in their notification preferences.
        $defaults = get_message_output_default_preferences();
        $this->assertEmpty($defaults->email_provider_local_edtutor_escalation_locked);
        $this->assertEmpty($defaults->popup_provider_local_edtutor_escalation_locked);
    }

    /**
     * Create a user and assign them one of the plugin's system roles.
     *
     * @param string $shortname Role shortname.
     * @return \stdClass The user.
     */
    private function create_user_with_role(string $shortname): \stdClass {
        global $DB;
        $roleid = $DB->get_field('role', 'id', ['shortname' => $shortname], MUST_EXIST);
        $user = $this->getDataGenerator()->create_user();
        role_assign($roleid, $user->id, \context_system::instance());
        return $user;
    }

    /**
     * Create an escalated submission record for a new course, assignment, student and tutor.
     *
     * @return submission
     */
    private function create_escalated_submission(): submission {
        $course = $this->getDataGenerator()->create_course();
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $course->id]);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $tutor = $this->getDataGenerator()->create_user();

        $submission = new submission(0, (object)[
            'studentid' => $student->id,
            'tutorid' => $tutor->id,
            'courseid' => $course->id,
            'cmid' => $assign->cmid,
            'assignid' => $assign->id,
            'contextid' => \context_module::instance($assign->cmid)->id,
            'status' => submission::STATUS_ESCALATED,
            'failurereason' => 'Closed',
        ]);
        $submission->create();
        return $submission;
    }
}
