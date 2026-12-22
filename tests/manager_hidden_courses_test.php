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
 * Tests for the courses a tutor hides for a student on the Education Tutor dashboard.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_edtutor\manager::set_course_hidden
 * @covers \local_edtutor\manager::get_hidden_courses
 */
final class manager_hidden_courses_test extends \advanced_testcase {
    /**
     * Hiding is per tutor and student, idempotent, and showing removes it again.
     */
    public function test_set_course_hidden(): void {
        global $DB;
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $course1 = $generator->create_course();
        $course2 = $generator->create_course();
        $tutor1 = $generator->create_user();
        $tutor2 = $generator->create_user();
        $student1 = $generator->create_user();
        $student2 = $generator->create_user();

        manager::set_course_hidden($tutor1->id, $student1->id, $course1->id, true);
        // A repeated hide keeps the single existing record.
        manager::set_course_hidden($tutor1->id, $student1->id, $course1->id, true);
        manager::set_course_hidden($tutor1->id, $student2->id, $course2->id, true);
        manager::set_course_hidden($tutor2->id, $student1->id, $course2->id, true);

        $this->assertEquals(3, $DB->count_records('local_edtutor_hiddencourse'));
        $this->assertEquals([
            $student1->id . '-' . $course1->id => true,
            $student2->id . '-' . $course2->id => true,
        ], manager::get_hidden_courses($tutor1->id));
        $this->assertEquals(
            [$student1->id . '-' . $course2->id => true],
            manager::get_hidden_courses($tutor2->id)
        );

        manager::set_course_hidden($tutor1->id, $student1->id, $course1->id, false);
        // Showing a course that is not hidden is a no-op.
        manager::set_course_hidden($tutor1->id, $student1->id, $course2->id, false);

        $this->assertEquals(
            [$student2->id . '-' . $course2->id => true],
            manager::get_hidden_courses($tutor1->id)
        );
        $this->assertCount(1, manager::get_hidden_courses($tutor2->id));
    }
}
