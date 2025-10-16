<?php
$var_integer = 0;

$var_string = "Lucas";

$var_boolean = false;

echo "Integer: " . $var_integer . "\n";
echo "String: " . $var_string . "\n";
echo "Boolean: " . ($var_boolean ? 'true' : 'false') . "\n";

const myName = "Lucas";


//Task1
echo myName . "\n";


//Task2
$var_HW = "Hello World";
echo $var_HW . "\n";
$var_Upper_HW = strtoupper($var_HW);
echo $var_Upper_HW . "\n";

$var_HW_Count = strlen($var_HW);
echo $var_HW_Count . "\n";

echo strrev($var_HW) . "\n";

$var_text = "Aquest és el curs de PHP";

echo $var_HW . " " . $var_text . "\n";



//Task3

$X = 10;
$Y = 20;

$N = 5.5;
$M = 2.5;

### VAR1 && VAR2

echo "Variable X: " . $X . "\n";
echo "Variable Y: " . $Y . "\n";
echo $X + $Y . "\n";
echo $X - $Y . "\n";
echo $X * $Y . "\n";

echo var_dump($X > $Y);
echo var_dump($X < $Y);
echo var_dump($X == $Y);
echo var_dump($X != $Y);

### ----------- ###


### VAR3 && VAR4

echo "Variable N: " . $N;
echo "Variable M: " . $M;
echo $N + $M . "\n";
echo $N - $M . "\n";
echo $N * $M . "\n";
echo var_dump($N >= $M);
echo var_dump($N <= $M);
echo var_dump($N == $M);
echo var_dump($N != $M);

echo "Double X: " . ($X * 2) . "\n";
echo "Double Y: " . ($Y * 2) . "\n";
echo "Double N: " . ($N * 2) . "\n";
echo "Double M: " . ($M * 2) . "\n";



echo operation(1, 2.2, 'suma');

function operation($x, $y, $operation): string
{
    switch ($operation) {
        case 'suma':
            return $x + $y . "\n";
            break;
        case 'resta':
            return $x - $y . "\n";
            break;
        case 'producte':
            return $x * $y . "\n";
            break;
        default:
            return "Invalid operation\n";
            break;
    }
}

### ----------- ###


# TASK 4

function operation2($x, $y): void
{
    if ($x == null)
        $x = 10;
    $num = $y;

    for ($i = 0; $i < $x; $i++) {
        echo $y . "\n";
        $y += $num;

    }
}

operation2(null, 5);




// TASK 5

function GradeCalculator($num): string
{

    switch (true) {
        case ($num >= 60):
            return "Primera Divisió\n";
            break;
        case ($num >= 45 && $num <= 59):
            return "Segonda Divisió\n";
            break;
        case ($num >= 33 && $num <= 44):
            return "Notable\n";
            break;
        case ($num < 33):
            return "Reprovar\n";
            break;
        default:
            return "Nota invàlida\n";
            break;
    }

}

echo GradeCalculator(70);


/// Task 6

function isBitten(): bool
{
    if (rand(0, 1) == 1) {
        return true;
    } else {
        return false;

    }
}

var_dump(isBitten());



// LEVEL 2 

//TASK 1
function callCost($minutes): void
{

    $totalAmount = 0;

    if ($minutes <= 3) {
        $totalAmount = 10;
        echo $totalAmount . "\n";
        return;
    } else {
        $totalAmount = 10;
        for ($i = 3; $i < $minutes; $i++) {
            $totalAmount += 5;
        }
    }
}

callCost(10)

    ?>