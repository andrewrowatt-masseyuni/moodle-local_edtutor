# Changes

## v1.6.0 - 2026122206

### Upgrade notes

- The "Education tutor role shortname" setting is now "Education tutor role", chosen from a list. The existing value is migrated automatically.
- On new installations, the standard Manager role no longer receives `local/edtutor:processsubmissions` by default. Existing sites keep their current permissions.

### Added

- "Education tutor support" role, created on install and upgrade, for staff who complete submissions manually. This replaces the "Support staff" username list setting.
- `local/edtutor:receiveescalations` capability. Notifications go only to users who hold both this and `local/edtutor:processsubmissions` at system level, and each user can turn them off in their notification preferences.
- "Education Tutor submission queue" link in the user menu for users who can process submissions.
- Links to the student, assignment and course in the manual submission notification.

## v1.5.0 - 2026122203

### Added

- Tutors can hide a whole course for a student on the dashboard, along with all of its assessments (#10).
- Grades that the student can see are shown on the dashboard. Selecting a grade logs in as the student and opens the activity, where any feedback can be viewed (#14).
- "No due date" label on activities without a due date (#12).
- New dashboard status filters (#12):
  - Overdue, due in the next N days, or no due date
  - All not yet submitted
  - Not submitted, no due date
  - Submitted, awaiting grade
  - Graded
- Work waiting for support staff to submit it manually is now identified on the dashboard and the "Submit on behalf of student" page.

### Changed

- Graded work, and work waiting for manual submission, is no longer shown as not submitted or overdue.
- Existing dashboard status filters have been reworded, and the "Hidden" filter now covers both assessments and courses.
- Redesigned the "Submit on behalf of student" page as numbered steps, with assignments grouped by status and ordered by due date.
- Assignments that are already submitted, graded or waiting for manual submission can no longer be submitted on a student's behalf.

## v1.4.0 - 2026072100

- Initial production release.
