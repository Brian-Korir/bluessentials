<?php
/**
 * Convenience redirect when the project is opened from the XAMPP htdocs root,
 * e.g. http://localhost/bluessentials/ -> http://localhost/bluessentials/public/
 */
$target = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/public/';
header('Location: ' . $target, true, 302);
exit;
