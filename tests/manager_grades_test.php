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
 * Tests for the student-visible grades shown on the Education Tutor dashboard.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \local_edtutor\manager::get_visible_grades
 */
final class manager_grades_test extends \advanced_testcase {
    /** @var \stdClass Course. */
    protected \stdClass $course;

    /** @var \stdClass Graded student. */
    protected \stdClass $student1;

    /** @var \stdClass Student without a grade. */
    protected \stdClass $student2;

    /**
     * Create a course with two enrolled students.
     */
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        require_once($CFG->libdir . '/gradelib.php');
        require_once($CFG->dirroot . '/mod/assign/locallib.php');
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $this->course = $generator->create_course();
        $this->student1 = $generator->create_and_enrol($this->course, 'student');
        $this->student2 = $generator->create_and_enrol($this->course, 'student');
    }

    /**
     * Create an activity and return its course module and grade item.
     *
     * @param string $modname 'assign' or 'quiz'.
     * @param array $record Extra module settings.
     * @return array The cm_info and the grade_item.
     */
    protected function create_activity(string $modname, array $record = []): array {
        $module = $this->getDataGenerator()->create_module($modname, ['course' => $this->course->id] + $record);
        $cm = get_fast_modinfo($this->course)->get_cm($module->cmid);
        $gradeitem = \grade_item::fetch([
            'courseid' => $this->course->id,
            'itemtype' => 'mod',
            'itemmodule' => $modname,
            'iteminstance' => $module->id,
            'itemnumber' => 0,
        ]);
        return [$cm, $gradeitem];
    }

    /**
     * Grade a student through the activity, as a teacher would.
     *
     * @param \grade_item $gradeitem
     * @param \stdClass $student
     * @param float $grade
     * @param array $extra Extra grade data, such as a marking workflow state.
     */
    protected function grade(\grade_item $gradeitem, \stdClass $student, float $grade, array $extra = []): void {
        $this->setAdminUser();
        $this->getDataGenerator()->create_grade_grade([
            'itemid' => $gradeitem->id,
            'userid' => $student->id,
            'grade' => $grade,
        ] + $extra);
    }

    /**
     * Fetch the visible grades for both students.
     *
     * @param \cm_info $cm
     * @return string[]
     */
    protected function visible_grades(\cm_info $cm): array {
        return manager::get_visible_grades($cm, [$this->student1->id, $this->student2->id]);
    }

    /**
     * A released grade is formatted as "Grade: x / y - z%"; ungraded students are left out.
     */
    public function test_visible_grade_is_formatted(): void {
        [$cm, $gradeitem] = $this->create_activity('assign', ['grade' => 100]);
        $this->grade($gradeitem, $this->student1, 95);

        $this->assertSame([$this->student1->id => 'Grade: 95 / 100 - 95%'], $this->visible_grades($cm));
    }

    /**
     * Fractional grades keep their decimals, without trailing zeros.
     */
    public function test_fractional_grade(): void {
        [$cm, $gradeitem] = $this->create_activity('assign', ['grade' => 40]);
        $this->grade($gradeitem, $this->student1, 35);

        $this->assertSame('Grade: 35 / 40 - 87.5%', $this->visible_grades($cm)[$this->student1->id]);
    }

    /**
     * Scale grades show the scale item.
     */
    public function test_scale_grade(): void {
        $scale = $this->getDataGenerator()->create_scale(['scale' => 'Poor,Good,Excellent']);
        [$cm, $gradeitem] = $this->create_activity('assign', ['grade' => -$scale->id]);
        $this->grade($gradeitem, $this->student1, 3);

        $this->assertSame('Grade: Excellent', $this->visible_grades($cm)[$this->student1->id]);
    }

    /**
     * No grades are returned when the grade item is hidden from students.
     */
    public function test_hidden_grade_item(): void {
        [$cm, $gradeitem] = $this->create_activity('assign');
        $this->grade($gradeitem, $this->student1, 95);
        $gradeitem->set_hidden(1);

        $this->assertSame([], $this->visible_grades($cm));
    }

    /**
     * A grade item hidden until a future date is not visible yet, and is once the date has passed.
     */
    public function test_hidden_until(): void {
        [$cm, $gradeitem] = $this->create_activity('assign');
        $this->grade($gradeitem, $this->student1, 95);

        $gradeitem->set_hidden(time() + DAYSECS);
        $this->assertSame([], $this->visible_grades($cm));

        $gradeitem->set_hidden(time() - DAYSECS);
        $this->assertArrayHasKey($this->student1->id, $this->visible_grades($cm));
    }

    /**
     * An individually hidden grade is left out.
     */
    public function test_hidden_grade(): void {
        [$cm, $gradeitem] = $this->create_activity('assign');
        $this->grade($gradeitem, $this->student1, 95);
        $this->grade($gradeitem, $this->student2, 80);
        \grade_grade::fetch(['itemid' => $gradeitem->id, 'userid' => $this->student1->id])->set_hidden(1);

        $this->assertSame([$this->student2->id => 'Grade: 80 / 100 - 80%'], $this->visible_grades($cm));
    }

    /**
     * Assignment grades under marking workflow show only once released.
     */
    public function test_marking_workflow_unreleased(): void {
        [$cm, $gradeitem] = $this->create_activity('assign', ['markingworkflow' => 1]);
        $this->grade($gradeitem, $this->student1, 95, ['workflowstate' => ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE]);
        $this->assertSame([], $this->visible_grades($cm));

        $this->grade($gradeitem, $this->student1, 95, ['workflowstate' => ASSIGN_MARKING_WORKFLOW_STATE_RELEASED]);
        $this->assertSame([$this->student1->id => 'Grade: 95 / 100 - 95%'], $this->visible_grades($cm));
    }

    /**
     * Quiz grades are visible once the quiz grade item allows it.
     */
    public function test_quiz_grade(): void {
        [$cm, $gradeitem] = $this->create_activity('quiz', ['grade' => 10, 'sumgrades' => 10]);
        // Quiz grades are pushed by quiz_save_best_grade(); setting the gradebook grade directly
        // keeps the test focused on visibility.
        grade_update('mod/quiz', $this->course->id, 'mod', 'quiz', $cm->instance, 0, [
            'userid' => $this->student1->id,
            'rawgrade' => 8,
        ]);

        $this->assertSame([$this->student1->id => 'Grade: 8 / 10 - 80%'], $this->visible_grades($cm));
    }

    /**
     * No students means no work.
     */
    public function test_no_students(): void {
        [$cm] = $this->create_activity('assign');
        $this->assertSame([], manager::get_visible_grades($cm, []));
    }
}
