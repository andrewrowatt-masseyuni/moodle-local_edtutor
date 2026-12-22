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
 * Language strings for Education tutor submissions.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addallocation'] = 'Add allocation';
$string['allocationadded'] = 'Allocation added';
$string['allocationaddednorole'] = 'Allocation added, but no education tutor role is selected in the plugin settings, so the tutor was not given the role. Select the role in the plugin settings, or assign a suitable role to the tutor manually.';
$string['allocationremoved'] = 'Allocation removed';
$string['allocations'] = 'Allocations';
$string['allocationsadded'] = '{$a} allocations added';
$string['allocationsexist'] = 'All of the selected students are already allocated to this tutor';
$string['alreadysubmittednotice'] = 'This assignment has already been submitted or graded, so it cannot be submitted on the student\'s behalf.';
$string['assessmenthidden'] = 'The assessment has been hidden.';
$string['assessmentshown'] = 'The assessment is now shown.';
$string['assignmentoptiondue'] = '{$a->name} – due {$a->date}';
$string['backtotutorarea'] = 'Back to the tutor area';
$string['bycourse'] = 'By course';
$string['bystudent'] = 'By student';
$string['cannotsubmitonbehalf'] = 'Cannot submit on behalf for this activity type';
$string['choosecoursefirst'] = 'Choose a course first';
$string['choosestudentfirst'] = 'Choose a student first';
$string['completedby'] = 'Completed by';
$string['completedon'] = 'Completed on';
$string['completionnotes'] = 'Notes';
$string['completionnotes_help'] = 'Optional notes about how this submission was completed.';
$string['confirmremoveallocation'] = 'Remove the allocation of {$a->student} to {$a->tutor}?';
$string['coursehidden'] = 'The course has been hidden.';
$string['coursehiddenbadge'] = 'Course hidden';
$string['courseshown'] = 'The course is now shown.';
$string['createdby'] = 'Created by';
$string['createdon'] = 'Created on';
$string['dashboard'] = 'Education Tutor dashboard';
$string['dashboardmenu'] = 'Education Tutor dashboard';
$string['digestupdated'] = 'Email digest type updated for {$a}';
$string['dueon'] = 'Due {$a}';
$string['edtutor:loginas'] = 'Log in as allocated students at site level';
$string['edtutor:manageallocations'] = 'Manage tutor and student allocations';
$string['edtutor:processsubmissions'] = 'Process and complete escalated submissions';
$string['edtutor:receiveescalations'] = 'Receive notifications of submissions that need manual completion';
$string['edtutor:setpreferences'] = 'Set forum preferences for allocated students';
$string['edtutor:submit'] = 'Submit assignments on behalf of allocated students';
$string['edtutormanagerrole'] = 'Education tutor manager';
$string['edtutormanagerrole_desc'] = 'Education tutor managers can manage which students are allocated to each education tutor, and view and complete escalated submissions.';
$string['edtutorrole'] = 'Education tutor';
$string['edtutorrole_desc'] = 'Education tutors can submit assignments and set forum preferences on behalf of the students allocated to them.';
$string['edtutorsupportrole'] = 'Education tutor support';
$string['edtutorsupportrole_desc'] = 'Education tutor support staff view and complete submissions that could not be made automatically, and are notified when one needs to be completed manually.';
$string['emaildigestfor'] = 'Email digest type for {$a}';
$string['error:alreadycompleted'] = 'This submission has already been completed.';
$string['error:alreadyloggedinas'] = 'You are already logged in as another user. Log out to return to your own account first.';
$string['error:cannotloginas'] = 'You cannot log in as this user.';
$string['error:cannotview'] = 'You do not have permission to view this submission.';
$string['error:invalidassignment'] = 'Invalid assignment selection.';
$string['error:invalidcourse'] = 'Invalid course selection.';
$string['error:notallocated'] = 'You are not allocated to this student.';
$string['error:notescalated'] = 'Only submissions awaiting manual completion can be marked as completed.';
$string['error:studentnotfound'] = 'Please select a valid student.';
$string['error:submissionnotfound'] = 'Submission not found.';
$string['error:tutornotfound'] = 'Please select a valid tutor.';
$string['error:tutornotrole'] = 'The selected user does not have the education tutor role.';
$string['escalation_body'] = 'A submission made by tutor {$a->tutor} on behalf of student {$a->student} for "{$a->assignment}" in {$a->course} could not be submitted automatically.

Reason: {$a->reason}

Please review the submission, complete it manually, and mark it as completed here: {$a->url}';
$string['escalation_small'] = 'A submission for {$a->student} needs manual completion.';
$string['escalation_subject'] = 'Tutor submission needs manual completion: {$a->student}';
$string['event_submission_autosubmitted'] = 'On-behalf submission submitted automatically';
$string['event_submission_completed'] = 'On-behalf submission completed manually';
$string['event_submission_created'] = 'On-behalf submission created';
$string['event_submission_escalated'] = 'On-behalf submission escalated';
$string['extension'] = 'Extension';
$string['filterallcourses'] = 'Show all courses';
$string['filterallstudents'] = 'Show all students';
$string['gotoassignment'] = 'Go to the assignment';
$string['graded'] = 'Graded';
$string['gradescale'] = 'Grade: {$a}';
$string['gradetooltip'] = 'Click to login as the student to see grade and any feedback in context';
$string['gradevalue'] = 'Grade: {$a->grade} / {$a->max} - {$a->percent}%';
$string['hiddenondashboard'] = 'Hidden on dashboard';
$string['hideassessment'] = 'Hide assessment';
$string['hideassessmentconfirm'] = 'Are you sure you want to hide "{$a->activity}" in {$a->course} for {$a->student}?';
$string['hideassessmentwarning'] = 'Hidden assessments no longer appear on your dashboard for this student. Use this for overdue assessments that will never be submitted. To see them again, choose "Hidden assessments and courses" in the Status filter.';
$string['hidecourse'] = 'Hide course';
$string['hidecourseconfirm'] = 'Are you sure you want to hide {$a->course} for {$a->student}?';
$string['hidecoursewarning'] = 'The course and all of its assessments no longer appear on your dashboard for this student. Use this for courses with no assessments, or that are not relevant to the student. To see it again, choose "Hidden assessments and courses" in the Status filter.';
$string['lastcourseaccess'] = 'Last course access';
$string['loginas'] = 'Login as';
$string['loginasstudent'] = 'Log in as the student';
$string['loginasstudentname'] = 'Login as {$a}';
$string['loginonbehalf'] = 'Login on behalf';
$string['manageallocations'] = 'Manage allocations';
$string['manageallocationsmenu'] = 'Manage Education Tutor allocations';
$string['markcomplete'] = 'Mark as completed';
$string['markcompleteheading'] = 'Mark submission as completed';
$string['messageprovider:escalation'] = 'Submission needs manual completion';
$string['mysubmissions'] = 'My on-behalf submissions';
$string['noactivities'] = 'No assignments or quizzes.';
$string['noallocations'] = 'There are no allocations yet.';
$string['noassignmentsincourse'] = 'There are no assignments in the selected course.';
$string['nocourses'] = 'Not enrolled in any courses.';
$string['nocoursesforstudent'] = 'The selected student is not enrolled in any courses.';
$string['nocourseswithstudents'] = 'None of your allocated students are enrolled in a course yet.';
$string['noduedate'] = 'No due date';
$string['noduedateheading'] = 'The following activities have no due date set';
$string['noduedatetooltip'] = 'I cannot detect a due date for this activity. It may be visible on the course page using the Login as feature.';
$string['nofiles'] = 'No files were uploaded.';
$string['nomatchingitems'] = 'Nothing matches the current filters.';
$string['nostudentsallocated'] = 'You do not have any students allocated to you. Contact the course coordinator if this is unexpected.';
$string['nosubmissions'] = 'You have not made any submissions yet.';
$string['notext'] = 'No online text was entered.';
$string['notsubmitted'] = 'Not submitted';
$string['notutorsavailable'] = 'There are no education tutors to choose from yet. A site administrator can set one up by adding an allocation, or by assigning the education tutor role.';
$string['onlinetext'] = 'Online text';
$string['outcome_escalated'] = 'The submission could not be made automatically and has been sent to support staff to complete. Reason: {$a}';
$string['outcome_submitted'] = 'The submission was made automatically on behalf of {$a}.';
$string['overdue'] = 'Overdue';
$string['pendingsubmissionwarning'] = 'This work was already handed in on {$a->date} by {$a->tutor} and is waiting for support staff to submit it manually, so it cannot be submitted again.';
$string['pendingtooltip'] = 'Handed in on the student\'s behalf and waiting for support staff to submit it manually.';
$string['pluginname'] = 'Education tutor submissions';
$string['privacy:metadata:local_edtutor_allocation'] = 'Allocations of students to education tutors.';
$string['privacy:metadata:local_edtutor_allocation:studentid'] = 'The user id of the allocated student.';
$string['privacy:metadata:local_edtutor_allocation:tutorid'] = 'The user id of the tutor.';
$string['privacy:metadata:local_edtutor_files'] = 'Files uploaded by tutors as part of on-behalf submissions.';
$string['privacy:metadata:local_edtutor_hidden'] = 'Assessments a tutor has hidden for a student on their dashboard.';
$string['privacy:metadata:local_edtutor_hidden:studentid'] = 'The user id of the student the assessment is hidden for.';
$string['privacy:metadata:local_edtutor_hidden:tutorid'] = 'The user id of the tutor who hid the assessment.';
$string['privacy:metadata:local_edtutor_hiddencourse'] = 'Courses a tutor has hidden for a student on their dashboard.';
$string['privacy:metadata:local_edtutor_hiddencourse:studentid'] = 'The user id of the student the course is hidden for.';
$string['privacy:metadata:local_edtutor_hiddencourse:tutorid'] = 'The user id of the tutor who hid the course.';
$string['privacy:metadata:local_edtutor_submission'] = 'Submissions made on behalf of students by education tutors.';
$string['privacy:metadata:local_edtutor_submission:completedby'] = 'The user id of the support staff member who completed the submission manually.';
$string['privacy:metadata:local_edtutor_submission:onlinetext'] = 'The online text content of the submission.';
$string['privacy:metadata:local_edtutor_submission:studentid'] = 'The user id of the student the work was submitted for.';
$string['privacy:metadata:local_edtutor_submission:tutorid'] = 'The user id of the tutor who created the submission.';
$string['privacy:metadata:preference:local_edtutor_dashboard_timeframe'] = 'The dashboard status filter (such as overdue, all not yet submitted, or graded) last chosen by the user.';
$string['privacy:metadata:preference:local_edtutor_dashboard_view'] = 'The dashboard layout (by student or by course) last chosen by the user.';
$string['queueempty'] = 'There are no submissions awaiting manual completion.';
$string['queueheading'] = 'Submissions awaiting manual completion';
$string['reason'] = 'Reason';
$string['reason_exception'] = 'An unexpected error occurred: {$a}';
$string['reason_nocapability'] = 'The tutor does not have permission to submit on behalf of students in this activity.';
$string['reason_nofileplugin'] = 'File submissions are not enabled for this assignment, so it must be completed manually.';
$string['reason_notassign'] = 'The selected activity is not a standard assignment.';
$string['reason_notextplugin'] = 'Online text is not enabled for this assignment, so it must be completed manually.';
$string['reason_notopen'] = 'The assignment is not open for submission (it may be closed or past its cut-off date).';
$string['reason_restricted'] = 'Access restrictions on this assignment prevent the student from reaching it, so it must be completed manually.';
$string['reason_savefailed'] = 'Saving the submission failed: {$a}';
$string['reason_teamsubmission'] = 'This assignment uses group submissions, which must be completed manually.';
$string['returntomyaccount'] = 'Log out and return to my account';
$string['selectassignment'] = 'Assignment';
$string['selectcourse'] = 'Course';
$string['selectstudent'] = 'Student';
$string['setstudentpreferences'] = 'Set student preferences';
$string['settings:supportcourseid'] = 'Tutor support course id';
$string['settings:supportcourseid_desc'] = 'Optional course id of the education tutor support site. When set, links to the tutor area are added to that course.';
$string['settings:tutorrole'] = 'Education tutor role';
$string['settings:tutorrole_desc'] = 'The system role given to education tutors when a student is allocated to them, and removed when they have none left. Tutors are chosen from the users holding this role. It needs local/edtutor:submit, local/edtutor:loginas, local/edtutor:setpreferences, mod/assign:editothersubmission and moodle/site:viewuseridentity set to Allow. The plugin creates a suitable "Education tutor" role when it is installed.';
$string['settings:upcomingdays'] = 'Upcoming assessment window (days)';
$string['settings:upcomingdays_desc'] = 'Number of days ahead within which an unsubmitted assessment counts as upcoming for the dashboard "Overdue or due in the next N days" status filters.';
$string['showcourse'] = 'Show course';
$string['status'] = 'Status';
$string['status_cancelled'] = 'Cancelled';
$string['status_completed'] = 'Completed manually';
$string['status_draft'] = 'Draft';
$string['status_escalated'] = 'Pending manual submission';
$string['status_submitted_auto'] = 'Submitted automatically';
$string['student'] = 'Student';
$string['studentpreferences'] = 'Student forum preferences';
$string['studentpreferences_desc'] = 'Set the forum email digest type for each of your allocated students. Changes are saved immediately.';
$string['studentpreferencesmenu'] = 'Set student forum preferences';
$string['students'] = 'Students';
$string['submissioncompleted'] = 'The submission has been marked as completed.';
$string['submissiondetails'] = 'Submission details';
$string['submissionempty'] = 'Add at least one file or some online text before submitting.';
$string['submissionfiles'] = 'Files';
$string['submissionfiles_help'] = 'Upload the file(s) that make up the student\'s submission.';
$string['submissionqueue'] = 'Submission queue';
$string['submissionqueuemenu'] = 'Education Tutor submission queue';
$string['submitas'] = 'Submit';
$string['submitonbehalf'] = 'Submit on behalf of student';
$string['submitonbehalfaction'] = 'Submit on behalf';
$string['submitted'] = 'Submitted';
$string['submittedfiles'] = 'Submitted files';
$string['target'] = 'Target assignment';
$string['timeframeall'] = 'Everything (except hidden)';
$string['timeframeawaitinggrade'] = 'Submitted, awaiting grade';
$string['timeframeduesoon'] = 'Overdue or due in the next {$a} days';
$string['timeframeduesoonnodue'] = 'Overdue, due in the next {$a} days, or no due date';
$string['timeframegraded'] = 'Graded';
$string['timeframehidden'] = 'Hidden assessments and courses';
$string['timeframenoduedate'] = 'Not submitted, no due date';
$string['timeframeoutstanding'] = 'All not yet submitted';
$string['timeframeoverdue'] = 'Overdue';
$string['tutor'] = 'Tutor';
$string['tutorarea'] = 'Submit on behalf of a student';
$string['unsupportedsubmissiontype'] = 'This assignment requires a "{$a}" submission which is currently not supported. You can still proceed, but the submission will need to be handled by a support staff member.';
$string['viewsubmission'] = 'View submission';
