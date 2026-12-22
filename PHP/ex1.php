/*The user enters a number, if the number is positive, the program writes all the numbers from 0 to that positive number, 
one at a time. If the number is negative, the program writes all the numbers from that negative number to 0. Also one at a time.

Example:

If "3" is entered the program should return "1 2 3"

If you enter "-4" the program must thunder "-4 -3 -2 -1"

public class Main {
    public static void main(String[] args) { //always include this and the line above for now
        Scanner myObj = new Scanner(System.in);
        System.out.println("What is your number?");

        int myNumber = myObj.nextInt();

        if (myNumber > 0) {
            while (myNumber > 0) {
                System.out.println(myNumber);
                myNumber--;
            }
        }
        if (myNumber < 0) {
            while (myNumber < 0) {
                System.out.println(myNumber);
                myNumber++;
            }
        }
    }
}

*/
<?php

$yourNumber = readline("What is your number? ");

while ($yourNumber > 0) {
    echo $yourNumber;
    --$yourNumber;
}

while ($yourNumber < 0) {
    echo $yourNumber;
    ++$yourNumber;
}
