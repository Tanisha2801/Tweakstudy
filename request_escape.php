<?php
/*
 * The old code builds SQL by joining request values into the query string.
 * It was written for the old PHP "magic quotes" feature, which escaped all
 * request data automatically. PHP 8 has no magic quotes, so this does the same
 * job once per request, using the real database connection.
 * New code should still use prepared statements.
 */
if (!function_exists('escape_request_globals')) {
    function escape_request_globals($con)
    {
        static $done = false;
        if ($done || !$con) {
            return;
        }
        $done = true;
        $esc = function (&$v) use ($con) {
            if (is_string($v)) {
                $v = mysqli_real_escape_string($con, $v);
            }
        };
        array_walk_recursive($_GET, $esc);
        array_walk_recursive($_POST, $esc);
        array_walk_recursive($_REQUEST, $esc);
    }
}
