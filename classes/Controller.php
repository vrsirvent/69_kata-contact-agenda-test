<?php

class Controller {

    private Agenda $agenda;

    public function __construct() {
        $this->agenda = new Agenda();
    }

    public function addContact(): void {
        $contact = new Contact(
            Message::getInput('First Name:'),
            Message::getInput('Last Name:'),
            Message::getInput('Phone:'),
            Message::getInput('Email:')
        );
        $this->agenda->addContact($contact);
        Message::show('Contact added.');
    }

    public function removeContact(): void {
        $phone = Message::getInput('Contact to remove (Enter phone number):');
        $removed = $this->agenda->removeContact($phone);
        Message::show($removed ? 'Deleted contact.' : 'Contact not found.');
    }

    public function findContact(): void {
        $phone = Message::getInput('Contact to find (Enter phone number):');
        $contact = $this->agenda->findContact($phone);
        Message::show($contact ? 'Contact found: ' . $contact->toString() : 'Contact not found.');
    }

    public function listContacts(): void {
        $contacts = $this->agenda->listContacts();
        if (empty($contacts)) {
            Message::show('No contacts.');
        } else {
            foreach ($contacts as $contact) {
                Message::show($contact->toString());
            }
        }
    }

    public function exportContacts(): void {
        $this->agenda->exportContacts('agenda');
        Message::show('  File exported: agenda.txt');
    }

    public function exit(): void {
        Message::show('Exiting. Goodbye!');
    }
}

?>
