<?php
/**
 * Automatic LLMs.txt Generator -- storefront autoloader configuration.
 *
 * Breakpoint 1000 runs after every observer is attached, including those that
 * other plugins register at 999 (Scheduled Events Pro does), so whatever they
 * add on NOTIFY_LLMSTXT_RENDER_END is in a rebuild triggered by a page view.
 * The page itself has not started, so the init script can keep a published
 * llms.txt file up to date without touching the page being served.
 *
 * @package  LlmsTxt
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$autoLoadConfig[1000][] = [
    'autoType' => 'init_script',
    'loadFile' => 'init_llms_txt.php',
];
