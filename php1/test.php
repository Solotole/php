#!usr/bin/env php
<?php include 'cookie.php';
cookie();

if (!isset($_COOKIE[cookie_name])) {
    echo "cookie name is not set";
} else {
    echo 'cookie is set';
    echo ' and name is ' . $_COOKIE[cookie_name] . " and value is " + $_COOKIE[cookie_value];
}
?>