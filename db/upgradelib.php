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
 * Helpers shared by the install and upgrade scripts.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Create the "Education tutor support" system role, unless a role with its shortname exists.
 *
 * Holders process escalated submissions and are the only users who receive the
 * escalation notification. The local/edtutor:* capabilities must already be
 * registered (see update_capabilities()).
 *
 * @return void
 */
function local_edtutor_create_support_role(): void {
    global $DB;

    if ($DB->record_exists('role', ['shortname' => 'edtutorsupport'])) {
        return;
    }

    $systemcontext = context_system::instance();
    $roleid = create_role(
        get_string('edtutorsupportrole', 'local_edtutor'),
        'edtutorsupport',
        get_string('edtutorsupportrole_desc', 'local_edtutor')
    );
    set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
    assign_capability('local/edtutor:processsubmissions', CAP_ALLOW, $roleid, $systemcontext->id);
    assign_capability('local/edtutor:receiveescalations', CAP_ALLOW, $roleid, $systemcontext->id);
    // Show the configured identity fields (such as ID number) in the queue.
    assign_capability('moodle/site:viewuseridentity', CAP_ALLOW, $roleid, $systemcontext->id);
}
