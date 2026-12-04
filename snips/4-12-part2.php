<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/barcodes.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$longString = implode('', $lines);
dump(strlen($longString));
dump($longString);


function differentChars(string $barcode): array {
	$colors = [];
	foreach (str_split($barcode) as $char) {
		if ($char == '?') {
			continue;
		}
		if (!in_array($char, $colors)) {
			$colors[] = $char;
		}
	}
	return $colors;
}

function cutAndTest($barcode): int {
	for ($i = 4; $i < strlen($barcode); $i++) {
		$parts = str_split($barcode, $i);
		for ($j = 1; $j <= $i; $j++) {
			$iCharString = getCharString($parts, $j);
			if (count(differentChars($iCharString)) > 1) {
				break;
			} elseif ($i==$j) {
				return $i;
			}
		}
	}

	return 0;
}

function getCharString(array $parts, int $position): string {
	$firstChar = [];
	foreach ($parts as $part) {
		$firstChar[] = substr($part, $position - 1, 1);
	}
	return implode($firstChar ?? []);
}

dump(cutAndTest($longString));
