<?php

declare(strict_types=1);
set_time_limit(600);
$input = file_get_contents(__DIR__ . '/shovel.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
foreach ($lines as $key => $line) {
	if (str_contains($line, 'is at')) {
		$exact[] = $line;
	}
	if (str_contains($line, 'is between')) {
		$between[] = $line;
	}
	if (str_contains($line, 'from')) {
		$relative[] = $line;
	}
}

function addOneStep(string $input, int $position, bool $startAtFirstCharacter = false): string {
	return $input . strrev(substr($input, $startAtFirstCharacter ? 0 : $position - 1, $position));
}

function getPassword(string $input, int $passwordStart, int $passwordLength): string {
	$i = 1;
	while(strlen($input) < $passwordStart + $passwordLength) {
		$input = addOneStep($input, $i);
		$i++;
	}
	return substr($input, $passwordStart - 1, $passwordLength);
}
dump(getPassword('abcde', 100000000, 8));
dump(getPassword('tqwjdmvk', 1622, 16));


$step = 1;
$inputs = [];
function getPasswordOptimized(string $input, int $passwordStart, int $passwordLength, array &$inputs, int &$step): string {
	$inputs[$step] = $input;
	while(strlen($inputs[$step]) + $step - 1  < 100){ #$passwordStart + $passwordLength) {
		$nextInput = addOneStep($inputs[$step], $step, true);
		$inputs[$step + 1] = substr($nextInput, 1);
		dump($inputs);
		unset($inputs[$step]);
		$step++;
	}
	dump($inputs);
	return substr($inputs[$step], $passwordStart - $step, $passwordLength);
}

dump(getPasswordOptimized('abcde', 10000000000000060, 8, $inputs, $step));

