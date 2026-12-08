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

function addOneStep(string $input, int $position): string {
	return $input . strrev(substr($input, $position - 1, $position));
}

function getPassword(string $input, int $passwordStart, int $passwordLength): string {
	$i = 1;
	while(strlen($input) < $passwordStart + $passwordLength) {
		$input = addOneStep($input, $i);
		$i++;
	}
	return substr($input, $passwordStart - 1, $passwordLength);
}
dump(getPassword('abcde', 60, 8));
dump(getPassword('tqwjdmvk', 1622, 16));


