*/package sprint0;
import java.util.Locale;
import java.util.Scanner;

public class Ex2 {
    static void main(String[] args) {
        Scanner myObj = new Scanner(System.in);
        System.out.println("What is your password?");

        String myPassword = myObj.nextLine();
        boolean is8Characters = myPassword.length() >= 8;
        boolean hasUpperCase = !myPassword.equals(myPassword.toLowerCase());
        boolean hasNumber = false;


        for (int i = 0; i < myPassword.length(); i++) {
            char c = myPassword.charAt(i);
            if (Character.isDigit(c)) {
                hasNumber = true;
            }

        }

        if (is8Characters && hasUpperCase && hasNumber) {
            System.out.println("Password has been saved!");
        } else {
            System.out.println("Password MUST  have 8 or more characters, and upper case character, and a number.");
        }

    }
}
/*

<?php

$yourPassword = readline("What is your password? ");

$is8Chars = strlen($yourPassword) >= 8;
$hasUpperCase = (bool) preg_match('/[A-Z]/', $yourPassword);
$hasNumber = (bool) preg_match("/[0-9]/", $yourPassword);

if ($is8Chars and $hasUpperCase and $hasNumber) {
    echo "Password Saved!";
} else {
    echo "Password must contain at least 8 characters, an upper case character and a number >:( ";
}


