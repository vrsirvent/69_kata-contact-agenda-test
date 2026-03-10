<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../classes/Contact.php';
require_once __DIR__ . '/../classes/Agenda.php';

class AgendaTest extends TestCase {

    public function testAddContact() {
        $agenda = new Agenda();
        $contact = new Contact('Anita', 'Casita', '324578954', 'anita@test.com');

        $agenda->addContact($contact);

        $this->assertCount(1, $agenda->listContacts());
    }

    public function testFindContactThatExists() {
        $agenda = new Agenda();
        $contact = new Contact('Anita', 'Casita', '324578954', 'anita@test.com');
        $agenda->addContact($contact);

        $found = $agenda->findContact('324578954');

        $this->assertNotNull($found);
    }

    public function testFindContactThatDoesNotExist() {
        $agenda = new Agenda();

        $found = $agenda->findContact('000000000');

        $this->assertNull($found);
    }

    public function testRemoveContactThatExists() {
        $agenda = new Agenda();
        $contact = new Contact('Anita', 'Casita', '324578954', 'anita@test.com');
        $agenda->addContact($contact);

        $result = $agenda->removeContact('324578954');

        $this->assertTrue($result);
    }

    public function testRemoveContactThatDoesNotExist() {
        $agenda = new Agenda();

        $result = $agenda->removeContact('000000000');

        $this->assertFalse($result);
    }

    public function testEmptyAgenda() {
        $agenda = new Agenda();

        $this->assertEmpty($agenda->listContacts());
    }
}
