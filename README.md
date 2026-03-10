# kata-contact-agenda-test

Kata 69 per l'especialitat fullstackPHP 4-12-25

Donat el codi font d'exemple(relatiu a la [kata anterior](https://github.com/CloudSalander/kata-contact-agenda)) o la teva pròpia solució,pensa i programa tests automatitzats.

## Run all tests:

```bash
./vendor/bin/phpunit tests/
```

- ContactTest.php

`testCreateContact` > Checks that a contact is created with the correct data
`testShowContact` > Checks that `toString()` includes the name and phone number

- AgendaTest.php

`testAddContact` > Checks that a contact can be added
`testFindContactThatExists` > Checks that an existing contact can be found
`testFindContactThatDoesNotExist` > Checks that `null` is returned when the contact does not exist
`testRemoveContactThatExists` > Checks that a contact can be removed
`testRemoveContactThatDoesNotExist` > Checks that `false` is returned when the contact does not exist
`testEmptyAgenda` > Checks that the agenda starts empty
