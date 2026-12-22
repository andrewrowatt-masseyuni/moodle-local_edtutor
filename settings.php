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
 * Admin settings and links for Education tutor submissions.
 *
 * @package    local_edtutor
 * @copyright  2026 Andrew Rowatt <A.J.Rowatt@massey.ac.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_edtutor', get_string('pluginname', 'local_edtutor'));
    $ADMIN->add('localplugins', $settings);

    $settings->add(new admin_setting_configtext(
        'local_edtutor/supportcourseid',
        get_string('settings:supportcourseid', 'local_edtutor'),
        get_string('settings:supportcourseid_desc', 'local_edtutor'),
        '',
        PARAM_INT
    ));

    // Only roles that can be assigned at system level can be given to tutors there.
    // The role list is only needed when the settings are being displayed or saved.
    $tutorroles = [0 => get_string('none')];
    $defaulttutorroleid = 0;
    if ($ADMIN->fulltree) {
        $systemroleids = get_roles_for_contextlevels(CONTEXT_SYSTEM);
        $rolenames = role_get_names(context_system::instance(), ROLENAME_ORIGINAL, true);
        $tutorroles += array_intersect_key($rolenames, array_flip($systemroleids));
        $defaulttutorroleid = (int)$DB->get_field('role', 'id', ['shortname' => 'edtutor']);
    }
    $settings->add(new admin_setting_configselect(
        'local_edtutor/tutorroleid',
        get_string('settings:tutorrole', 'local_edtutor'),
        get_string('settings:tutorrole_desc', 'local_edtutor'),
        $defaulttutorroleid,
        $tutorroles
    ));

    $settings->add(new admin_setting_configtext(
        'local_edtutor/upcomingdays',
        get_string('settings:upcomingdays', 'local_edtutor'),
        get_string('settings:upcomingdays_desc', 'local_edtutor'),
        14,
        PARAM_INT
    ));

    // Admin menu links to the management pages (each page also enforces its own capability,
    // so users with the capability can reach them directly by URL too).
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_edtutor_allocations',
        get_string('manageallocations', 'local_edtutor'),
        new moodle_url('/local/edtutor/allocations.php'),
        'local/edtutor:manageallocations'
    ));

    $ADMIN->add('localplugins', new admin_externalpage(
        'local_edtutor_queue',
        get_string('submissionqueue', 'local_edtutor'),
        new moodle_url('/local/edtutor/queue.php'),
        'local/edtutor:processsubmissions'
    ));
}
