#!/usr/bin/env php
<?php
interface name {
    public function abs($nums);
}
class Fruit implements name {
    const GREETING = "Jambo matunda";
    public $color;
    protected $taste;
    function __construct($clr, $ts) {
        $this->color = $clr;
        $this->taste = $ts;
    }
    function __destruct() {
        echo "The fruit's taste is {$this->taste} and color is {$this->color}";
    }
    protected function intro() {
        return "This is a fruit with {$this->color} and taste {$this->taste}";
    }
    public function abs($nums) {
        if ($nums < 0) {
            echo $nums * -1;
        } else if ($nums == 0) {
            echo $nums;
        } else {
            echo $nums;
        }
    }
}
?>