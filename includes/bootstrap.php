<?php
/**
 * Loaded at the top of every page.
 * Defines paths, loads helpers and demo data, and works out the URL prefix
 * (BASE) so links and assets work from any folder depth, e.g. http://localhost/lecturerconnect/
 */
define('ROOT_PATH', dirname(__DIR__));
define('INC', ROOT_PATH . '/includes/');

require_once ROOT_PATH . '/config/app.php';
require_once INC . 'functions.php';
require_once INC . 'data.php';
require_once INC . 'components.php';

// How many folders deep is the current script? (root = 0, student/ = 1)
$scriptRelative = str_replace('\\', '/', substr(realpath($_SERVER['SCRIPT_FILENAME']), strlen(realpath(ROOT_PATH)) + 1));
if (defined('USE_ABSOLUTE_BASE')) {
    // Used by 404.php, because the browser URL can be at any depth
    define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/');
} else {
    define('BASE', str_repeat('../', substr_count($scriptRelative, '/')));
}
