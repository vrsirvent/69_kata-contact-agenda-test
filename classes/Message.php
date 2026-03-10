<?php

class Message {
    public static function show($message) {
        echo $message . PHP_EOL;
    }

    public static function getInput($label) {
        self::show($label);
        return trim(fgets(STDIN));
    }
}

?>
