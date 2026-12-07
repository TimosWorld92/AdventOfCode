<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/shovel.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
dump('number of points:' . count($lines));
$exact = $relative = $between = $position = [];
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

dump('number of exact:' . count($exact));
dump('number of relative:' . count($relative));
dump('number of between:' . count($between));


function checkExact(array $exact, array $position): array {
	foreach ($exact as $line) {
		$name = strstr($line, ' is at', true);
		$coordinates = trim(str_replace(' is at', '', strstr($line, ' is at')));
		$position[$name] = [
			'x' => (int)strstr($coordinates, ',', true),
			'y' => (int)substr(strstr($coordinates, ','), 1),
		];
	}
	return $position;
}

function checkRelative(array &$relative, array $position): array {
	foreach ($relative as $key => $line) {
		$name = trim(strstr($line, ' is', true));
		$relativeTo = trim(str_replace('from', '', strstr($line, 'from')));
		$distanceString = trim(strstr(str_replace('is', '', strstr($line, ' is')), 'from', true));
		$distance = [
			'x' => (int)strstr($distanceString, ',', true),
			'y' => (int)substr(strstr($distanceString, ','), 1),
		];
		if (in_array($relativeTo, array_keys($position))) {
			$position[$name] = [
				'x' => $position[$relativeTo]['x'] + $distance['x'],
				'y' => $position[$relativeTo]['y'] + $distance['y'],
			];
			unset($relative[$key]);
		}
	}
	return $position;
}

$relatives = [];
function checkBetween(array &$between, array $position, array &$relatives): array {
	foreach ($between as $key => $line) {
		$name = trim(strstr($line, ' is between', true));
		$relativeTo = trim(str_replace(' is between', '', strstr($line, ' is between')));
		$relativeA = trim(strstr($relativeTo, 'and', true));
		$relativeB = trim(str_replace('and', '', strstr($relativeTo, 'and')));
		if (in_array($relativeA, array_keys($position)) && in_array($relativeB, array_keys($position))) {
			$position[$name] = [
				'x' => ($position[$relativeA]['x'] + $position[$relativeB]['x']) / 2,
				'y' => ($position[$relativeA]['y'] + $position[$relativeB]['y']) / 2,
			];
			unset($between[$key]);
		}
		$relatives[$name] = [$relativeA, $relativeB];
	}
	return $position;
}

function checkForSamePoints(array &$relatives, array &$position): array {
	foreach ($relatives as $name => $rel) {
		foreach ($relatives as $n => $r) {
			if ((($r[0] == $rel[0] && $r[1] == $rel[1]) || ($r[0] == $rel[1] && $r[1] == $rel[0])) && $name !== $n ) {
				if (in_array($name, array_keys($position))) {
					if (!in_array($n, array_keys($position))) {
						$samePoints[] = ['positioned' => [$name, $n]];
					} else {
						$samePoints[] = ['positioned' => $name, 'notPositioned' => $n];
						$position[$n] = $position[$name];
						unset($relatives[$n]);
					}
				} else {
					if (in_array($n, array_keys($position))) {
						$samePoints[] = ['positioned' => $n, 'notPositioned' => $name];
						$position[$name] = $position[$n];
						unset($relatives[$name]);
					} else {
						$samePoints[] = ['notPositioned' => [$n, $name]];
					}
				}
			}
		}
	}
	return $samePoints ?? [];
}

$position = checkExact($exact, $position);
for ($i = 1; $i < 100; $i++) {
	$position = checkRelative($relative, $position);
	$position = checkBetween($between, $position, $relatives);
}
checkForSamePoints($relatives, $position);
for ($i = 1; $i < 100; $i++) {
	$position = checkRelative($relative, $position);
	$position = checkBetween($between, $position, $relatives);
}
dump(count($position));
dump($relatives);
$position = checkRelative($relative, $position);
$position = checkBetween($between, $position, $relatives);
dump($position);
dump('relatives');
dump('samePoints123');
dump(checkForSamePoints($relatives, $position));
dump(count($position));
