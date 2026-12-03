<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/forest.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
foreach ($lines as $key => $line) {
	$i=0;
	foreach (str_split($line) as $char) {
		if ($char == '#') {
			$treepositions[] = ['x' => $key, 'y' => $i];
		}
		$i++;
	}
}

foreach ($treepositions as $key => $treeposition){
	foreach ($treepositions as $key2 => $position){
		if ($key === $key2) {
			continue;
		}
		if ($treeposition['x'] === $position['x'] && $treeposition['y'] > $position['y']) {
			$xTreeCouples[] = [$treeposition, $position];
		}
		if ($treeposition['y'] === $position['y']) {
			$yTreeCouples[] = [$treeposition, $position];
		}
	}
}
foreach ($xTreeCouples as $key => $xTreeCouple) {
	foreach ($xTreeCouples as $key2 => $otherxTreeCouple) {
		if ($key === $key2) {
			continue;
		}
		if ($xTreeCouple[0]['x'] >= $otherxTreeCouple[0]['x']) {
			continue;
		}
		if ($xTreeCouple[0]['y'] === $otherxTreeCouple[0]['y'] && $xTreeCouple[1]['y'] === $otherxTreeCouple[1]['y']) {
			$rectangles[] = [$xTreeCouple, $otherxTreeCouple];
		}
	}
}
foreach ($rectangles as $key => $rectangle) {
	$xLength = abs($rectangle[0][0]['y'] - $rectangle[0][1]['y']);
	$yLength = abs($rectangle[0][0]['x'] - $rectangle[1][0]['x']);
	if ($xLength === $yLength) {
		$squares[] = $rectangle;
	}
}
dump('Number of Square:' . count($squares ?? []));
dump($squares);
