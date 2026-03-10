<?php

require_once 'classes/Agenda.php';
require_once 'classes/Contact.php';
require_once 'classes/Message.php';
require_once 'classes/Menu.php';
require_once 'classes/Controller.php';

$controller = new Controller();
$loopActive = true;

while ($loopActive) {
    $option = Menu::show();

    match($option) {
        '1' => $controller->addContact(),
        '2' => $controller->removeContact(),
        '3' => $controller->findContact(),
        '4' => $controller->listContacts(),
        '5' => $controller->exportContacts(),
        '0' => [$controller->exit(), $loopActive = false],
        default => Message::show('Invalid option.')
    };
}

?>
