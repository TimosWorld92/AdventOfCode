<?php

declare(strict_types=1);

function addNumber(int $input, int $currentValue = 0): int {
	$valueAsString = (string) $currentValue;
    $returnValue = (int)($valueAsString . $input);
    if ($returnValue > 9999) {
        return $currentValue;
    }
    return $returnValue;
}

function multiply(int $input, int $currentValue = 0): int {
    $returnValue = (int)($input * $currentValue);
    if ($returnValue > 9999) {
        return $currentValue;
    }
    return $returnValue;
}

function dividing(int $input, int $currentValue = 0): int {
    return (int) ($currentValue / $input);
}

function replace(int $search, int $replace, int $currentValue = 0): int {
    return (int) str_replace((string) $search, (string) $replace, (string) $currentValue);
}

function oct(int $currentValue = 0): int {
    $returnValue = (int)decoct($currentValue);
    if ($returnValue > 9999) {
        return $currentValue;
    }
    return $returnValue;
}

function bksp(int $currentValue = 0): int {
    return (int) ($currentValue / 10);
}


function pushButtons(string $function1, string $function2, string $function3): int {
    $value = pushButton($function1);
    $value = pushButton($function2, $value);
    return pushButton($function3, $value);
}

function pushButton(string $function, int $currentValue = 0): int|string {
    if (str_contains($function, 'a') ) {
        return addNumber((int)substr($function, 1, 1), $currentValue);
    }
    if (str_contains($function, 'm') ) {
        return multiply((int)substr($function, 1, 1), $currentValue);
    }
    if (str_contains($function, 'd') ) {
        return dividing((int)substr($function, 1, 1), $currentValue);
    }
    if (str_contains($function, 'r') ) {
        return replace(
            (int)substr($function, 1, 1),
            (int)substr($function, 2, 1),
            $currentValue
        );
    }
    if (str_contains($function, 'oct') ) {
        return oct($currentValue);
    }
    if (str_contains($function, 'bksp') ) {
        return bksp($currentValue);
    }
    return 'ERROR';
}


$possibilities = [
    'a6',
    'm8',
    'a9',
    'm9',
    'd3',
    'r05',
    'r19',
    'oct',
    'bksp',
];

$numbers = json_decode(file_get_contents('array_of_numbers.txt'), true);
$value = 0;
for ($j = 0; $j <= 10000; $j++) {
    for ($i = 0; $i <= 1000; $i++) {
        $randomNumber = rand(0, 8);
        $value = $newNumber = pushButton($possibilities[$randomNumber], $value);
        if (!in_array($newNumber, $numbers)) {
            $numbers[] = $newNumber;
        }
    }
}


sort($numbers);
file_put_contents('array_of_numbers.txt', json_encode($numbers));
for ($i = 0; $i < 10000; $i++) {
    if (!in_array($i, $numbers)) {
        $missingNumbers[] = $i;
    }
}
dump($missingNumbers);
$sum = 0;
foreach ($numbers as $number) {
    $sum += $number;
}
dump($sum);
