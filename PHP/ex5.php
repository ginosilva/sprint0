<?php

/* Using object-oriented programming, try to create a contact directory. Each contact will have:

» Name
» Surnames
» Phone number
» Email
In the address book we can add new contacts,
view a contact by entering their first and last name, and view all registered contacts. */

class Contact {
    private string $name;
    private string $surname;
    private int $phone;
    private string $email;

    function __construct(string $name, string $surname, int $phone, string $email) {
    $this->name = $name;
    $this->surname = $surname;
    $this->phone = $phone;
    $this->email = $email;
  }
  function getName() {
    return $this->name;
  }
    function getSurname() {
    return $this->surname;
  }
    function getPhone() {
    return $this->phone;
  }
    function getEmail() {
    return $this->email;
  }
}

Class AddressBook {
    private string $name;
    private array $contacts = []; // define here only, then not needed in the constructor

    function __construct(string $name) {
        $this->name = $name;
    }
 function getName() {
    return $this->name;
  }
    function getContacts() {
    return $this->contacts;
  }

  function newContact(string $name, string $surname, int $phone, string $email) {
    $c = new Contact($name, $surname, $phone, $email);
    array_push($this->contacts,$c);
  }

  function findContact(string $name, string $lastname) {
    foreach ($this->contacts as $contact) {
        if ($contact->getName() === $name && $contact->getSurname() === $lastname) {
            return $contact;
        } 
    }
    return null;
  }
}

$testBook = new AddressBook("test");

$option = "";

while ($option !== "0") {
    echo "\n---Contact Directory---\n";
    echo "1. Add new contact\n";
    echo "2. Find contact\n";
    echo "3. List all contacts\n";
    echo "0. Exit\n";
    
    $option = readline("Choose an option: \n");

    switch ($option) {
        case "1":
            $firstname = readline("what is the first name?\n");
            $lastname = readline("what is the last name?\n");
            $phone = readline("what is the phone number?\n");
            $email = readline("what is the email address?\n");
            $newcontact = new Contact($firstname, $lastname, $phone, $email);
            $testBook->newContact($firstname,$lastname,$phone,$email);
            echo "Contact created!\n";
            break;
        
        case "2":
            $firstname = readline("what is the first name?\n");
            $lastname = readline("what is the last name?\n");
            $foundContact = $testBook->findContact($firstname, $lastname);
            echo $foundContact->getName() . "\n";
            echo $foundContact->getSurname() . "\n";
            echo $foundContact->getPhone() . "\n";
            echo $foundContact->getEmail() . "\n";
            break;

        case "3":
            foreach ($testBook->getContacts() as $contact) {
                echo $contact->getName() . "\n";
                echo $contact->getSurname() . "\n";
                echo $contact->getPhone() . "\n";
                echo $contact->getEmail() . "\n";
            }
            break;
        
        case "0":
            echo "Goodbye!";
            break;
        
        default:
            echo "option not found";
            break;
    }
}


/*

            switch (option) {
                case "1" -> {
                    System.out.print("What's the first name? ");
                    String name = sc.nextLine();
                    System.out.print("What's the last name? ");
                    String surname = sc.nextLine();
                    System.out.print("What's the phone number? ");
                    int phone = sc.nextInt();
                    System.out.print("What's the email? ");
                    sc.nextLine();
                    String email = sc.nextLine();
                    testBook.newContact(name,surname,phone,email);
                    System.out.println("Contact created!");
                }
                case "2" -> {
                    System.out.print("What's the first name? ");
                    String name = sc.nextLine();
                    System.out.print("What's the last name? ");
                    String surname = sc.nextLine();
                    // String foundName = testBook.findContact(name, surname).getName(); is it redundant to do the search twice? should i store the object returned and run getters from that?
                    //String foundSurname = testBook.findContact(name, surname).getSurname();
                    Contact foundContact = testBook.findContact(name, surname);
                    if (foundContact != null) {
                        String foundName = foundContact.getName();
                        String foundSurname = foundContact.getSurname();
                        int foundPhone = foundContact.getPhone();
                        String foundEmail = foundContact.getEmail();
                        System.out.println("Contact found!");
                        System.out.println("First name: " + foundName);
                        System.out.println("Last name: " + foundSurname);
                        System.out.println("Phone Number: " + foundPhone);
                        System.out.println("Email Address: " + foundEmail);
                    } else {
                        System.out.println("Contact not found!");
                    }
                }
                case "3" -> {
                    for (Contact c : testBook.getContacts()) {
                        System.out.println(c.getName());
                        System.out.println(c.getSurname());
                        System.out.println(c.getPhone());
                        System.out.println(c.getEmail());
                    }
                }
                case "0" -> System.out.println("Goodbye!");
                default  -> System.out.println("Invalid option");


    public void newContact(String name, String surname, int phone, String email) {
        Contact c = new Contact(name, surname, phone, email);
        contacts.add(c);
    }
    public Contact findContact(String name, String surname) {
        for (Contact c : contacts) {
            if (c.getName().equals(name) && c.getSurname().equals(surname)) {
                return c;
            }
        }
        return null;
    }

}


class Fruit {
  public $name;
  public $color;

  function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  function get_details() {
    echo "Name: " . $this->name . ". Color: " . $this->color .".<br>";
  }
}

$apple = new Fruit('Apple', 'Red');
$apple->get_details();

$banana = new Fruit('Banana', 'Yellow');
$banana->get_details();*/