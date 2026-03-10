<?php

class Menu {

    public static function show(): string {
        Message::show("\nCONTACTS MENU");
        Message::show('1. Add');
        Message::show('2. Delete');
        Message::show('3. Find');
        Message::show('4. List');
        Message::show('5. Export file');
        Message::show('0. Exit');

        return Message::getInput('Select number: ');
    }
}

?>
