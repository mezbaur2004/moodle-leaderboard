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
 * Hook callbacks for mod_leaderboard.
 *
 * after_form_submission is dispatched at the very end of create_course(), for every
 * caller (course form, CSV upload, course requests, web services, data generators),
 * once section 0, enrolments and custom fields exist. The core course_created event
 * fires earlier, before section 0 exists, so it is not used.
 *
 * @package    mod_leaderboard
 * @copyright  2026 Mezbaur Are Rafi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core_course\hook\after_form_submission::class,
        'callback' => [\mod_leaderboard\local\provisioner::class, 'after_form_submission'],
    ],
];
