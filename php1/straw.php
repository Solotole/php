#!/usr/bin/env php
<?php
include 'class1.php';
trait taste {
    public function get_taste() {
        return $this->taste;
    }
}
trait color {
    public function get_color() {
        return $this->color;
    }
}
class Strawberry extends Fruit {
    public static $foobar = 'foobar';
    use taste, color;
    public function mo() {
        echo 'this is class ' . __CLASS__;
    }

    public function changeColor($newClr) {
        echo self::$foobar;
        $this->color = $newClr;
    }

    public function introx() {
        echo parent::GREETING;
        return $this->intro();
    }
}

$straw = new Strawberry("red", "sweet");
//$straw->mo();
// echo $straw->introx();
$straw->changeColor("orange");
// $straw->abs(-4);
//echo $straw->get_taste();
//echo $straw->get_color();
?>