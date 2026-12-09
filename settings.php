<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin administration pages are defined here.
 *
 * @package     qbank_genai
 * @category    admin
 * @copyright   2023 Christian Grévisse <christian.grevisse@uni.lu>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/bank/genai/lib.php');

if ($hassiteconfig) {
    $settings = new admin_settingpage('qbank_genai_settings', new lang_string('pluginname', 'qbank_genai'));

    if ($ADMIN->fulltree) {
        // API (OpenAI or Bedrock Mantle).
        $settings->add(new admin_setting_configselect(
            'qbank_genai/api',
            get_string('api', 'qbank_genai'),
            '',
            QBANK_GENAI_API_OPENAI,
            qbank_genai_get_apis()
        ));

        // API Key.
        $settings->add(new admin_setting_configpasswordunmask(
            'qbank_genai/apikey',
            get_string('apikey', 'qbank_genai'),
            get_string('apikey_help', 'qbank_genai'),
            '',
        ));

        // Model.
        $settings->add(new admin_setting_configtext(
            'qbank_genai/model',
            get_string('model', 'qbank_genai'),
            get_string('model_help', 'qbank_genai'),
            'gpt-6.2-sol',
        ));

        // Region.
        $settings->add(new admin_setting_configtext(
            'qbank_genai/region',
            get_string('region', 'qbank_genai'),
            get_string('region_help', 'qbank_genai'),
            '',
        ));
    }
}
