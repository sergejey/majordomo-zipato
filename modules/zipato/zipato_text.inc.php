<?php

if (!function_exists('zipato_text')) {
    function zipato_text($key, $default = '')
    {
        static $loaded = false;
        $requestedKey = $key;
        if (!$loaded) {
            $loaded = true;
            if (defined('ROOT')) {
                $lang = defined('SETTINGS_SITE_LANGUAGE') ? strtolower((string)SETTINGS_SITE_LANGUAGE) : '';
                if ($lang == 'ua') {
                    $lang = 'uk';
                }
                $prefix = ROOT . 'languages/zipato_';
                if ($lang != '' && file_exists($prefix . $lang . '.php')) {
                    include_once($prefix . $lang . '.php');
                }
                if (file_exists($prefix . 'default.php')) {
                    include_once($prefix . 'default.php');
                }
            }
        }
        $name = 'LANG_' . $requestedKey;
        return defined($name) ? constant($name) : $default;
    }
}
