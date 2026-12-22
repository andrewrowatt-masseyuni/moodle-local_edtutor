@local @local_edtutor @javascript
Feature: Education tutors can filter the dashboard
  In order to focus on the students and assessments that need attention
  As an education tutor
  I need to filter the dashboard by student, course and status

  Background:
    Given the following "users" exist:
      | username | firstname | lastname |
      | tutor1   | Tutor     | One      |
      | student1 | Anne      | Student  |
      | student2 | Bob       | Student  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
      | Course 2 | C2        | 0        |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
      | student2 | C1     | student |
      | student2 | C2     | student |
    And the following "activities" exist:
      | activity | course | idnumber | name             | assignsubmission_onlinetext_enabled | duedate       |
      | assign   | C1     | assign1  | Overdue assign   | 1                                   | ##yesterday## |
      | assign   | C2     | assign2  | Future assign    | 1                                   | ##+2 months## |
    And the following "activities" exist:
      | activity | course | idnumber | name   |
      | quiz     | C1     | quiz1    | Quiz 1 |
    And the following "local_edtutor > allocations" exist:
      | tutor  | student  |
      | tutor1 | student1 |
      | tutor1 | student2 |
    And the following "role assigns" exist:
      | user   | role    | contextlevel | reference |
      | tutor1 | edtutor | System       |           |
    And I change the window size to "large"

  Scenario: The default status shows only overdue or soon due assessments and the choice persists
    Given I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    Then I should see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "Status" to "Everything (except hidden)"
    Then I should see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I reload the page
    And I should see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"

  Scenario: Filtering by one student applies to both dashboard views
    Given I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    When I set the field "Status" to "Everything (except hidden)"
    And I set the field "Student" to "Anne Student (student1)"
    Then I should see "Anne Student" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Bob Student" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "View" to "By course"
    Then I should see "Anne Student" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And "//div[@data-region='local_edtutor-view-bycourse']//li[@data-region='local_edtutor-studentrow'][contains(., 'Bob Student')]" "xpath_element" should not be visible
    And "//div[@data-region='local_edtutor-view-bycourse']//li[@data-region='local_edtutor-studentrow'][not(contains(@class, 'local_edtutor-hidden'))][contains(., 'Bob Student')]" "xpath_element" should not exist
    And I should not see "Course 2" in the "[data-region='local_edtutor-view-bycourse']" "css_element"

  Scenario: Filtering for assessments without a due date
    Given the following "activities" exist:
      | activity | course | idnumber | name           | assignsubmission_onlinetext_enabled | submissiondrafts |
      | assign   | C1     | assign3  | Handed in work | 1                                   | 0                |
    And the following "mod_assign > submissions" exist:
      | assign  | user     | onlinetext |
      | assign3 | student1 | My essay   |
      | assign3 | student2 | My essay   |
    And I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    When I set the field "Status" to "Everything (except hidden)"
    Then I should see "Handed in work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "Status" to "Overdue, due in the next 14 days, or no due date"
    Then I should see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "Status" to "Not submitted, no due date"
    Then I should see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "View" to "By course"
    Then I should see "Quiz 1" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    When I reload the page
    Then the field "Status" matches value "Not submitted, no due date"
    And I should see "Quiz 1" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    When I set the field "Status" to "Overdue, due in the next 14 days, or no due date"
    Then I should see "Quiz 1" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bycourse']" "css_element"

  Scenario: Filtering for graded assessments
    Given the following "activities" exist:
      | activity | course | idnumber | name        | assignsubmission_onlinetext_enabled | submissiondrafts |
      | assign   | C2     | assign3  | Marked work | 1                                   | 0                |
    And the following "mod_assign > submissions" exist:
      | assign  | user     | onlinetext |
      | assign3 | student2 | My essay   |
    And the following "grade grades" exist:
      | gradeitem     | user     | grade |
      | Future assign | student2 | 80    |
      | Marked work   | student2 | 70    |
    And I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    When I set the field "Status" to "Graded"
    Then I should see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Grade: 80 / 100 - 80%" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    # A grade overrides the submission status, whether or not the work was submitted in Moodle.
    And I should see "Grade: 70 / 100 - 70%" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Submitted" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Not submitted" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Anne Student" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I reload the page
    Then the field "Status" matches value "Graded"
    And I should see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "View" to "By course"
    Then I should see "Future assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Course 1" in the "[data-region='local_edtutor-view-bycourse']" "css_element"

  Scenario: Filtering for all work not yet submitted and for work awaiting a grade
    Given the following "activities" exist:
      | activity | course | idnumber | name           | assignsubmission_onlinetext_enabled | submissiondrafts |
      | assign   | C1     | assign3  | Handed in work | 1                                   | 0                |
      | assign   | C1     | assign4  | Marked work    | 1                                   | 0                |
    And the following "mod_assign > submissions" exist:
      | assign  | user     | onlinetext |
      | assign3 | student1 | My essay   |
      | assign3 | student2 | My essay   |
    And the following "grade grades" exist:
      | gradeitem   | user     | grade |
      | Marked work | student1 | 70    |
      | Marked work | student2 | 60    |
    And I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    # Work due beyond the upcoming window is still outstanding.
    When I set the field "Status" to "All not yet submitted"
    Then I should see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Marked work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    # Graded work is complete, so only submitted work without a visible grade is awaiting one.
    When I set the field "Status" to "Submitted, awaiting grade"
    Then I should see "Handed in work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Marked work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Future assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Quiz 1" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I reload the page
    Then the field "Status" matches value "Submitted, awaiting grade"
    And I should see "Handed in work" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "View" to "By course"
    Then I should see "Handed in work" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Marked work" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Course 2" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    When I set the field "Status" to "All not yet submitted"
    Then I should see "Future assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should not see "Handed in work" in the "[data-region='local_edtutor-view-bycourse']" "css_element"

  Scenario: Work pending manual submission counts as submitted
    Given the following "local_edtutor > submissions" exist:
      | student  | tutor  | activity |
      | student1 | tutor1 | assign1  |
    And I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    When I set the field "Student" to "Anne Student (student1)"
    Then I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "Status" to "Submitted, awaiting grade"
    Then I should see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Pending manual submission" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And "Submit" "link" should not exist in the "//div[@data-region='local_edtutor-view-bystudent']//div[@data-region='local_edtutor-activityrow'][contains(., 'Overdue assign')]" "xpath_element"
