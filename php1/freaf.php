#!/usr/bin/env php
<?php
$filepath = fopen('./webdictionary.txt', 'a+') or die('Unable to open');
// echo fread($filepath, filesize('webdictionary.txt'));
//echo fgets($filepath);
//echo fgets($filepath);
fwrite($filepath, 'hello, this is the newly inputted line\n');
while(!feof($filepath)) {
    echo fgetc($filepath);
}
fclose($filepath);
?>