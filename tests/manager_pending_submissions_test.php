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
 * Tests for finding a student's on-behalf submissions that await manual completion.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_edtutor\manager::get_pending_submissions
 */
final class manager_pending_submissions_test extends \advanced_testcase {
    /**
     * Only escalated submissions count, from any tutor, filtered by student and
     * optionally course, with the latest one per student and assignment returned.
     */
    public function test_get_pending_submissions(): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        /** @var \local_edtutor_generator $plugingenerator */
        $plugingenerator = $generator->get_plugin_generator('local_edtutor');

        $course = $generator->create_course();
        $othercourse = $generator->create_course();
        $assign1 = $generator->create_module('assign', ['course' => $course->id]);
        $assign2 = $generator->create_module('assign', ['course' => $course->id]);
        $assign3 = $generator->create_module('assign', ['course' => $course->id]);
        $otherassign = $generator->create_module('assign', ['course' => $othercourse->id]);
        $student = $generator->create_user();
        $otherstudent = $generator->create_user();
        $tutor1 = $generator->create_user();
        $tutor2 = $generator->create_user();

        // Two pending submissions on assignment 1, by different tutors: the later one wins.
        $plugingenerator->create_submission(['cmid' => $assign1->cmid, 'studentid' => $student->id, 'tutorid' => $tutor1->id]);
        $latest = $plugingenerator->create_submission([
            'cmid' => $assign1->cmid,
            'studentid' => $student->id,
            'tutorid' => $tutor2->id,
        ]);
        // Not pending: completed, submitted automatically, or cancelled.
        foreach ([submission::STATUS_COMPLETED, submission::STATUS_SUBMITTED_AUTO, submission::STATUS_CANCELLED] as $status) {
            $plugingenerator->create_submission([
                'cmid' => $assign2->cmid,
                'studentid' => $student->id,
                'tutorid' => $tutor1->id,
                'status' => $status,
            ]);
        }
        // Another student, and another course.
        $plugingenerator->create_submission(['cmid' => $assign3->cmid, 'studentid' => $otherstudent->id, 'tutorid' => $tutor1->id]);
        $plugingenerator->create_submission(['cmid' => $otherassign->cmid, 'studentid' => $student->id, 'tutorid' => $tutor1->id]);

        $pending = manager::get_pending_submissions([$student->id], $course->id);
        $this->assertEquals([$student->id . '-' . $assign1->cmid], array_keys($pending));
        $this->assertEquals($latest->get('id'), $pending[$student->id . '-' . $assign1->cmid]->get('id'));
        $this->assertEquals([], manager::get_pending_submissions([$otherstudent->id], $othercourse->id));

        // Across every course and several students at once.
        $pending = manager::get_pending_submissions([$student->id, $otherstudent->id]);
        $this->assertEqualsCanonicalizing([
            $student->id . '-' . $assign1->cmid,
            $student->id . '-' . $otherassign->cmid,
            $otherstudent->id . '-' . $assign3->cmid,
        ], array_keys($pending));
        $this->assertEquals([], manager::get_pending_submissions([]));
    }
}
