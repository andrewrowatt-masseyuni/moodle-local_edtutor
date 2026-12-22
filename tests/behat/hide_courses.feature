@local @local_edtutor @javascript
Feature: Education tutors can hide courses on the dashboard
  In order to focus on the courses that matter
  As an education tutor
  I need to hide courses that have no assessments or are not relevant for a student

  Background:
    Given the following "users" exist:
      | username | firstname | lastname |
      | tutor1   | Tutor     | One      |
      | student1 | Anne      | Student  |
    And the following "courses" exist:
      | fullname        | shortname | category |
      | Course 1        | C1        | 0        |
      | Support course  | C2        | 0        |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
      | student1 | C2     | student |
    And the following "activities" exist:
      | activity | course | idnumber | name           | assignsubmission_onlinetext_enabled | duedate       |
      | assign   | C1     | assign1  | Overdue assign | 1                                   | ##yesterday## |
    And the following "local_edtutor > allocations" exist:
      | tutor  | student  |
      | tutor1 | student1 |
    And the following "role assigns" exist:
      | user   | role    | contextlevel | reference |
      | tutor1 | edtutor | System       |           |
    And I change the window size to "large"

  Scenario: Hiding a course with no assessments removes it from the dashboard and Show course restores it
    Given I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    And I set the field "Status" to "Everything (except hidden)"
    Then I should see "Support course" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I click on "Hide course" "link" in the "//div[@data-region='local_edtutor-coursesection'][contains(., 'Support course')]" "xpath_element"
    Then I should see "Are you sure you want to hide Support course"
    When I press "Confirm"
    Then I should see "The course has been hidden."
    And I should not see "Support course" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "Status" to "Hidden assessments and courses"
    Then I should see "Support course" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    And I should see "Course hidden" in the "//div[@data-region='local_edtutor-coursesection'][contains(., 'Support course')]" "xpath_element"
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I click on "Show course" "link" in the "//div[@data-region='local_edtutor-coursesection'][contains(., 'Support course')]" "xpath_element"
    Then I should see "The course is now shown."
    When I set the field "Status" to "Everything (except hidden)"
    Then I should see "Support course" in the "[data-region='local_edtutor-view-bystudent']" "css_element"

  Scenario: Hiding a course hides its assessments in both dashboard views
    Given I am on the "local_edtutor > dashboard" page logged in as "tutor1"
    When I click on "Hide course" "link" in the "//div[@data-region='local_edtutor-coursesection'][contains(., 'Course 1')]" "xpath_element"
    And I press "Confirm"
    Then I should see "The course has been hidden."
    And I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bystudent']" "css_element"
    When I set the field "View" to "By course"
    Then I should not see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    When I set the field "Status" to "Hidden assessments and courses"
    Then I should see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
    And I should see "Course hidden" in the "//div[@data-region='local_edtutor-view-bycourse']//li[@data-region='local_edtutor-studentrow'][contains(., 'Anne Student')]" "xpath_element"
    When I click on "Show course" "link" in the "//div[@data-region='local_edtutor-view-bycourse']//li[@data-region='local_edtutor-studentrow'][contains(., 'Anne Student')]" "xpath_element"
    Then I should see "The course is now shown."
    When I set the field "Status" to "Overdue"
    Then I should see "Overdue assign" in the "[data-region='local_edtutor-view-bycourse']" "css_element"
