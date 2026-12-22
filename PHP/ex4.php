/* In this program we will make 2 functions. Each of these functions will have a string as a parameter.

» The first function will detect if a string is a heterogram (no letter is repeated) such as "residue" or "broth".
» The second function will detect if a string is an isogram, that is, if in the same word the letters that appear do
so the same number of times. For example: "mama" or "papa".
package sprint0;
import java.util.Scanner;

public class Ex4 {
    static void main(String[] args) {
    Scanner myObj = new Scanner(System.in);
    System.out.println("Input the word");

    String myWord = myObj.nextLine();
        System.out.println(myWord);
        System.out.println("is a heterogram: " + detectHetero(myWord));
        System.out.println("is an isogram: " + detectIso(myWord));
    }

    static boolean detectIso(CharSequence myWord) {
        return myWord.length() != myWord.chars().distinct().count();
    }

    static boolean detectHetero(CharSequence myWord) {
        return myWord.length() == myWord.chars().distinct().count();
    }

}
*/

<?php

$yourWord = readline("What is your word? ");

function detectIso($yourWord) {
  $length = mb_strlen($yourWord);
  $characters = str_split($yourWord);
  $dedupcharacters = array_unique($characters);
  $uniquecount = count($dedupcharacters);
  $result = $length != $uniquecount;
  return $result;

}

function detectHetero($yourWord) {
  $length = mb_strlen($yourWord);
  $characters = str_split($yourWord);
  $dedupcharacters = array_unique($characters);
  $uniquecount = count($dedupcharacters);
  $result = $length == $uniquecount;
  return $result;
}

echo detectIso($yourWord) ? "Is an isogram \n" : "Is not an isogram \n";
echo detectHetero($yourWord) ? "Is a heterogram \n" : "Is not a heterogram \n";
