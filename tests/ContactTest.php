<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../classes/Contact.php';

class ContactTest extends TestCase {

    public function testCreateContact() {
        $contact = new Contact('Anita', 'Casita', '324578954', 'anita@test.com');

        $this->assertEquals('Anita', $contact->firstName);
        $this->assertEquals('Casita', $contact->lastName);
        $this->assertEquals('324578954', $contact->phone);
        $this->assertEquals('anita@test.com', $contact->email);
    }

    public function testShowContact() {
        $contact = new Contact('Anita', 'Casita', '324578954', 'anita@test.com');

        $text = $contact->toString();

        $this->assertStringContainsString('Anita', $text);
        $this->assertStringContainsString('324578954', $text);
    }
}
