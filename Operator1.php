<?php
//c) Write a program that checks whether a number is between 1 and 100 and even using logical operators (&&, ||, !).
$number = 40; 
if ($number >= 1 && $number <= 100) {
    echo "$number is between 1 and 100";
    if($number % 2 != 0) {
        echo " and it is odd.";
    } else {
        echo " and it is even.";
    }
} else {
    echo "$number does not meet the criteria.";
}
