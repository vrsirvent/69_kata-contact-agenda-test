<?php

class Agenda {
    private $contacts = [];

    public function addContact($contact) {
        $this->contacts[] = $contact;
    }

    public function removeContact($phone) {
        foreach ($this->contacts as $key => $contact) {
            if ($contact->phone === $phone) {
                unset($this->contacts[$key]);
                return true;
            }
        }
        return false;
    }

    public function findContact($phone) {
        foreach ($this->contacts as $contact) {
            if ($contact->phone === $phone) {
                return $contact;
            }
        }
        return null;
    }

    public function listContacts() {
        return $this->contacts;
    }

    public function exportContacts($fileName) {
        $data = '';
        foreach ($this->contacts as $contact) {
            $data .= $contact->toString() . PHP_EOL;
        }
        file_put_contents($fileName . '.txt', $data);
    }
}

?>
