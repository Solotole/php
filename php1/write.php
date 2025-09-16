#!/usr/bin/env php
<?php
$txt = fopen('webdictionary.txt', 'r') or die('no file as such exists');
$newfile = fopen('newfile', 'w');
while (!feof($txt)) {
    $sentence = fgets($txt);
    fwrite($newfile, $sentence);
}
fclose($txt);
fclose($newfile);
?>