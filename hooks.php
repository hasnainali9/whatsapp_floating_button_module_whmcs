<?php
/**
 * WHMCS WhatsApp Floating Button Hooks
 *
 * IMPORTANT:
 * Place this file at:
 *   /modules/addons/whatsapp_float/hooks.php
 *
 * WHMCS auto-loads addon hook files from the module directory.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Database\Capsule;

/**
 * Determine whether current page is homepage (best-effort across themes/routes).
 */
if (!function_exists('whatsapp_float_is_homepage')) {
    function whatsapp_float_is_homepage($vars = null)
    {
        if (is_array($vars) && isset($vars['filename'])) {
            return (string) $vars['filename'] === 'index';
        }

        $scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
        $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $rp = (string) ($_GET['rp'] ?? '');

        if ($scriptName === 'index.php' || $scriptName === '') {
            return true;
        }

        if ($rp === '/' || $rp === '' || $rp === '/index.php') {
            return true;
        }

        if ($requestUri === '/' || $requestUri === '' || stripos($requestUri, '/index.php') === 0) {
            return true;
        }

        return false;
    }
}

/**
 * Load addon settings.
 */
if (!function_exists('whatsapp_float_load_settings')) {
    function whatsapp_float_load_settings()
    {
        $moduleConfig = [];

        try {
            if (class_exists('WHMCS\\Database\\Capsule')) {
                $rows = Capsule::table('tbladdonmodules')
                    ->select(['setting', 'value'])
                    ->where('module', 'whatsapp_float')
                    ->get();

                foreach ($rows as $row) {
                    $moduleConfig[$row->setting] = $row->value;
                }
            } else {
                $result = full_query("SELECT setting, value FROM tbladdonmodules WHERE module = 'whatsapp_float'");
                while ($data = mysql_fetch_array($result)) {
                    $moduleConfig[$data['setting']] = $data['value'];
                }
            }
        } catch (Exception $e) {
            // Ignore
        }

        return $moduleConfig;
    }
}

/**
 * Ensure the generator function is available.
 * (WHMCS may not load the addon module file when only hooks execute.)
 */
if (!function_exists('whatsapp_float_generateHTML')) {
    $moduleFile = __DIR__ . DIRECTORY_SEPARATOR . 'whatsapp_float.php';
    if (is_file($moduleFile)) {
        require_once $moduleFile;
    }
}

add_hook('ClientAreaPage', 1, function ($vars) {
    $GLOBALS['whatsapp_float_settings'] = whatsapp_float_load_settings();
    $GLOBALS['whatsapp_float_injected'] = false;
});

add_hook('ClientAreaFooterOutput', 1, function ($vars) {
    if (!empty($GLOBALS['whatsapp_float_injected'])) {
        return '';
    }

    $moduleConfig = $GLOBALS['whatsapp_float_settings'] ?? whatsapp_float_load_settings();

    if (empty($moduleConfig['phone_number'])) {
        return '';
    }

    $forceShow = ($moduleConfig['force_show_everywhere'] ?? '') === 'on';
    $homepageOnly = ($moduleConfig['enable_homepage_only'] ?? '') === 'on';

    if ($homepageOnly && !$forceShow && !whatsapp_float_is_homepage($vars)) {
        return '';
    }

    if (!function_exists('whatsapp_float_generateHTML')) {
        return '';
    }

    $GLOBALS['whatsapp_float_injected'] = true;

    return whatsapp_float_generateHTML(
        $moduleConfig['phone_number'] ?? '',
        $moduleConfig['company_name'] ?? 'Support',
        $moduleConfig['logo_url'] ?? '',
        $moduleConfig['default_message'] ?? 'Hello! I would like to know more about your services.',
        $moduleConfig['button_position'] ?? 'bottom-right',
        $moduleConfig['button_size'] ?? 'medium',
        $moduleConfig['animation_style'] ?? 'pulse',
        ($moduleConfig['show_tooltip'] ?? 'on') === 'on',
        $moduleConfig['tooltip_text'] ?? 'Chat with us on WhatsApp',
        $moduleConfig['greeting_message'] ?? 'Hi! How can we help you?',
        $moduleConfig['logo_object_fit'] ?? 'cover',
        $moduleConfig['logo_object_position'] ?? 'center'
    );
});

add_hook('FrontEndOutput', 1, function ($vars) {
    if (!empty($GLOBALS['whatsapp_float_injected'])) {
        return;
    }

    $moduleConfig = $GLOBALS['whatsapp_float_settings'] ?? whatsapp_float_load_settings();
    if (empty($moduleConfig['phone_number'])) {
        return;
    }

    $forceShow = ($moduleConfig['force_show_everywhere'] ?? '') === 'on';
    $homepageOnly = ($moduleConfig['enable_homepage_only'] ?? '') === 'on';

    if ($homepageOnly && !$forceShow && !whatsapp_float_is_homepage($vars)) {
        return;
    }

    if (!function_exists('whatsapp_float_generateHTML')) {
        return;
    }

    $html = whatsapp_float_generateHTML(
        $moduleConfig['phone_number'] ?? '',
        $moduleConfig['company_name'] ?? 'Support',
        $moduleConfig['logo_url'] ?? '',
        $moduleConfig['default_message'] ?? 'Hello! I would like to know more about your services.',
        $moduleConfig['button_position'] ?? 'bottom-right',
        $moduleConfig['button_size'] ?? 'medium',
        $moduleConfig['animation_style'] ?? 'pulse',
        ($moduleConfig['show_tooltip'] ?? 'on') === 'on',
        $moduleConfig['tooltip_text'] ?? 'Chat with us on WhatsApp',
        $moduleConfig['greeting_message'] ?? 'Hi! How can we help you?',
        $moduleConfig['logo_object_fit'] ?? 'cover',
        $moduleConfig['logo_object_position'] ?? 'center'
    );

    $GLOBALS['whatsapp_float_injected'] = true;

    if (isset($vars['output']) && is_string($vars['output']) && stripos($vars['output'], '</body>') !== false) {
        $vars['output'] = preg_replace('/<\/body>/i', $html . "\n</body>", $vars['output'], 1);
        return $vars;
    }

    if (isset($vars['output']) && is_string($vars['output'])) {
        $vars['output'] .= "\n" . $html;
        return $vars;
    }
});
