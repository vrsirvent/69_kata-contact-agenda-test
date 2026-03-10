<?php

class Contact {
    public $firstName;
    public $lastName;
    public $phone;
    public $email;

    public function __construct($firstName, $lastName, $phone, $email) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->phone = $phone;
        $this->email = $email;
    }

    public function toString() {
        return $this->firstName . ' ' . $this->lastName . ' - Phone: ' . $this->phone . ', Email: ' . $this->email;
    }
}

?>
