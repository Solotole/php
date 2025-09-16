#!/usr/bin/env php
<?php
function reading($filepath) {
    $ef = readfile($filepath);
    return $ef;
}
?>