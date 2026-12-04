<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/barcodes.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$sum = 0;
foreach ($lines as $key => $line) {
	$solution = findFittingString($line);
	$solutions[$line] = $solution;
	$sum += strlen($solution);
}
dump($sum);
dump($solutions);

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

function stringFitsBarcode(string $barcode, string $string): bool {
	$i = 0;
	while(strlen($string) < strlen($barcode)) {
		$string = $string . $string;
	}

	foreach (str_split($barcode) as $char) {
		if ($char == '?') {
			$i++;
			continue;
		}
		if ($char != substr($string, $i, 1)) {
			return false;
		}

		$i++;
	}
	return true;
}



function findFittingString(string $barcode): string {
	$differentChars = differentChars($barcode);
	if (empty($barcode)) {
		return '';
	}

	if (empty($differentChars)) {
		return 'b';
	}
	$countOfChars = count($differentChars);
	if ($countOfChars == 1) {
		return $differentChars[0];
	}
	if ($countOfChars == 2) {
		$possibleString[] = $differentChars[0] . $differentChars[1];
		$possibleString[] = $differentChars[1] . $differentChars[0];
		$possibleString[] = $differentChars[0] . $differentChars[0] . $differentChars[1];
		$possibleString[] = $differentChars[0] . $differentChars[1] . $differentChars[0];
		$possibleString[] = $differentChars[1] . $differentChars[0] . $differentChars[0];
		$possibleString[] = $differentChars[1] . $differentChars[1] . $differentChars[0];
		$possibleString[] = $differentChars[1] . $differentChars[0] . $differentChars[1];
		$possibleString[] = $differentChars[0] . $differentChars[1] . $differentChars[1];
		foreach ($possibleString as $ps) {
			if (stringFitsBarcode($barcode, $ps)) {
				return $ps;
			}
		}
	}
	if ($countOfChars == 3) {
		$string1 = $differentChars[0] . $differentChars[1] . $differentChars[2];
		$string2 = $differentChars[0] . $differentChars[2] . $differentChars[1];
		$string3 = $differentChars[1] . $differentChars[0] . $differentChars[2];
		$string4 = $differentChars[1] . $differentChars[2] . $differentChars[0];
		$string5 = $differentChars[2] . $differentChars[1] . $differentChars[0];
		$string6 = $differentChars[2] . $differentChars[0] . $differentChars[1];
		if (stringFitsBarcode($barcode, $string1)) {
			return $string1;
		}
		if (stringFitsBarcode($barcode, $string2)) {
			return $string2;
		}
		if (stringFitsBarcode($barcode, $string3)) {
			return $string3;
		}
		if (stringFitsBarcode($barcode, $string4)) {
			return $string4;
		}
		if (stringFitsBarcode($barcode, $string5)) {
			return $string5;
		}
		if (stringFitsBarcode($barcode, $string6)) {
			return $string6;
		}
	}
	return findAnotherSolution($barcode, $differentChars);
}


function findAnotherSolution(string $barcode, array $differentChars): string {
	$barcodeTrimmed = rtrim($barcode, "?");

	$numberOfQuestionmarks = substr_count($barcodeTrimmed, '?');

	$possibilities = [$barcodeTrimmed];
	for ($i = 0; $i < $numberOfQuestionmarks; $i++) {
		foreach ($possibilities as $possibility) {
			$j = strpos($possibility, '?');
			foreach ($differentChars as $color) {
				$possibilities[] = substr_replace($possibility, $color, $j, 1);
			}
		}
	}
	foreach($possibilities as $possibility) {
		if (!str_contains($possibility, '?')) {
			$realPossibilities[] = $possibility;
		}
	}

	return findBestSolution($realPossibilities ?? []);
}

function findBestSolution(array $realPossibilities): string {
	foreach($realPossibilities as $possibility) {
		for ($i = 2; $i < strlen($possibility); $i++) {
			$shortPart = substr($possibility, 0, $i);
			$concated = $shortPart;
			while (strlen($concated) < strlen($possibility)) {
				$concated = $concated . $shortPart;
			}
			$finishedRepeat = substr($concated, 0, strlen($possibility));
			if ($finishedRepeat === $possibility) {
				$goodShit[] = $shortPart;
			}
		}
	}
	$bestOne = $goodShit[0] ?? $realPossibilities[0];
	foreach ($goodShit ?? [] as $gs) {
		if (strlen($gs) < strlen($bestOne)) {
			$bestOne = $gs;
		}

	}
	return $bestOne;
}

#dump(findAnotherSolution('????g?yb', ['g','y','b']));
#dump(findFittingString('o??v???y'));
#dump(stringFitsBarcode($line, 'ovvvvvvy') ? 1: 0);
