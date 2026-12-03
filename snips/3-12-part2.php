<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/forest.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$treepositions = null;
foreach ($lines as $key => $line) {
	$i=0;
	foreach (str_split($line) as $char) {
		if ($char == '#') {
			$treepositions[] = ['x' => $key, 'y' => $i];
		}
		$i++;
	}
}

foreach ($treepositions as $treeposition) {
	$treepositionList[$treeposition['x']][] = $treeposition['y'];
};
$squares = [];

foreach ($treepositions as $key => $treeposition) {
	foreach ($treepositions as $key2 => $secondTreeposition) {
		if ($key2 >= $key) {
			continue;
		}
		$thirdPoint = getNextPoint($treeposition, $secondTreeposition);
		if (!isInForest($thirdPoint['x'], $thirdPoint['y'], $treepositionList ?? [])) {
			continue;
		}
		$fourthPoint = getNextPoint($secondTreeposition, $thirdPoint);
		if (!isInForest($fourthPoint['x'], $fourthPoint['y'], $treepositionList ?? [])) {
			continue;
		}
		if (squareAlreadyExists($treeposition, $secondTreeposition, $thirdPoint, $fourthPoint, $squares)) {
			$squares[] = [$treeposition, $secondTreeposition, $thirdPoint, $fourthPoint];
		}
	}
}


dump('Number of squares:' . count($squares ?? []));
dump($squares ?? []);


function getNextPoint(array $firstPoint, array $secondPoint): array {
	$differenceX = $secondPoint['x'] - $firstPoint['x'];
	$differenceY = $secondPoint['y'] - $firstPoint['y'];
	return [
		'x' => $secondPoint['x'] - $differenceY,
		'y' => $secondPoint['y'] + $differenceX
	];
}

function isInForest(int $xCoordinate, int $yCoordinate, array $treepositionList): bool {
	$pointsOnLine = $treepositionList[$xCoordinate] ?? [];
	if (in_array($yCoordinate, $pointsOnLine)) {
		return true;
	}
	return false;
}
function squareAlreadyExists(mixed $treeposition, mixed $secondTreeposition, array $thirdPoint, array $fourthPoint, array $squares): bool {
	return !in_array([$treeposition, $secondTreeposition, $thirdPoint, $fourthPoint], $squares) &&
		!in_array([$secondTreeposition, $thirdPoint, $fourthPoint, $treeposition], $squares) &&
		!in_array([$thirdPoint, $fourthPoint, $treeposition, $secondTreeposition], $squares) &&
		!in_array([$fourthPoint, $treeposition, $secondTreeposition, $thirdPoint], $squares);
}
