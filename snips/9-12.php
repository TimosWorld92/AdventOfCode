<?php

declare(strict_types=1);
set_time_limit(600);
$input = file_get_contents(__DIR__ . '/mainboardtest.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$mainboard = [];
foreach ($lines as $key => $line) {
	$i = 1;
	foreach (str_split(trim($line)) as $char) {
		$mainboard[$key+1][$i] = $char;
		$i++;
	}
}
dump($mainboard);
function repairMainboard(array $mainboard): array {
	$mainboard = fixEdges($mainboard);
	$mainboardSize = count($mainboard);
	$mainboardBefore = $mainboard;
	$mainboardAfter = [];
	$i = 1;
	while ($mainboardBefore != $mainboardAfter) {
		$mainboardBefore = $mainboard;
		foreach($mainboard as $row => $line) {
			foreach($line as $key => $char) {
				if (isEdgeTile((int)$key, (int)$row, $mainboardSize)) {
					continue;
				}
				$topConnection = array_key_exists($row - 1, $mainboard)
				&& in_array($char, ['|', 'L', 'J', '.'])
				&& in_array($mainboard[$row-1][$key], ['|', 'F', '7', '.']) ? 1 : 0;
				$downConnection = array_key_exists($row + 1, $mainboard)
				&& in_array($char, ['|', 'F', '7', '.'])
				&& in_array($mainboard[$row+1][$key], ['|', 'L', 'J', '.'])? 1 : 0;
				$rightConnection = array_key_exists($key+1, $line)
				&& in_array($char, ['-', 'F', 'L', '.'])
				&& in_array($line[$key+1], ['-', '7', 'J', '.'])? 1 : 0;
				$leftConnection = array_key_exists($key-1, $line)
				&& in_array($char, ['-', '7', 'J', '.'])
				&& in_array($line[$key-1], ['-', 'F', 'L', '.'])? 1 : 0;
				if ($topConnection + $downConnection + $leftConnection + $rightConnection == 2) {
					if ($leftConnection && $topConnection) {
						$mainboard[$row][$key] = 'J';
					} else if ($leftConnection && $rightConnection) {
						$mainboard[$row][$key] = '-';
					} else if ($leftConnection && $downConnection) {
						$mainboard[$row][$key] = '7';
					} else if ($topConnection && $rightConnection) {
						$mainboard[$row][$key] = 'L';
					} else if ($topConnection && $downConnection) {
						$mainboard[$row][$key] = '|';
					} else if ($rightConnection && $downConnection) {
						$mainboard[$row][$key] = 'F';
					}
				}
			}
		}
		$i++;
		$mainboardAfter = $mainboard;
	}
	dump($i);
	return $mainboard;
}

function isEdgeTile(int $key, int $row, int $mainboardSize): bool {
	return ($key == 1 && $row == 1) ||
		($key == 1 && $row == $mainboardSize) ||
		($key == $mainboardSize && $row == 1) ||
		($key == $mainboardSize && $row == $mainboardSize);
}

function fixEdges(array $mainboard): array {
	$mainboard[1][1] = 'F';
	$mainboard[1][array_key_last($mainboard[1])] = '7';
	$mainboard[array_key_last($mainboard)][1] = 'L';
	$mainboard[array_key_last($mainboard)][array_key_last($mainboard[1])] = 'J';
	return $mainboard;
}

dump(repairMainboard($mainboard));
