#!/usr/bin/env php
<?php
function divide($a, $b) {
    if ($b == 0) {
        throw new Exception('divisor is 0');
    }
    return $a / $b;
}

try {
    $value = divide(4, 0);
    echo "ancwer is: " . $value;
} catch(Exception $e){
    echo $e->getMessage();
    echo $e->getfile();
    echo $e->getLine();
} finally {
    echo 'no way around this';
}
?>