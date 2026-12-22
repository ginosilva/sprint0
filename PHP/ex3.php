/* Given an array of temperatures, say:

» Maximum temperature.
» Minimum temperature.
» Average temperature.
» Days with more than 20 degrees.
Example: [17, 19, 18, 21, 20, 17, 19, 20, 21, 24, 26, 25, 20, 18, 19, 17, 22, 20, 25, 28, 25]

» Maximum temperature = 28.
» Minimum temperature = 17.
» Average temperature = 21.
» Days with more than 20 degrees = 9.
package sprint0;
import java.util.Arrays;

public class Ex3 {
    static void main(String[] args) {
        int[] temps = {17, 19, 18, 21, 20, 17, 19, 20, 21, 24, 26, 25, 20, 18, 19, 17, 22, 20, 25, 28, 25};

    /* int maxTemp = 0;
    for (i = 0; i < temps.length; i++) {
        if (temps[i] > maxTemp) {
            maxTemp = temps[i];
        }
    } */
        int max = Arrays.stream(temps).max().getAsInt();
        int min = Arrays.stream(temps).min().getAsInt();
        double avg = Arrays.stream(temps).average().getAsDouble();
        long daysOver20 = Arrays.stream(temps).filter(x -> x > 20).count();

        System.out.println(max);
        System.out.println(min);
        System.out.println(avg);
        System.out.println(daysOver20);
    }
} /*

<?php

$temps = array(17, 19, 18, 21, 20, 17, 19, 20, 21, 24, 26, 25, 20, 18, 19, 17, 22, 20, 25, 28, 25);

$max = max($temps);
$min = min($temps);
$avg = array_sum($temps)/count($temps);
$over20 = count(array_filter($temps, fn($t) => $t > 20));

echo "$max \n";
echo "$min \n";
echo "$avg \n";
echo "$over20 \n";