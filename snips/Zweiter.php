<?php

declare(strict_types=1);

$waypoints = [
	0 => 'r',
	1 => 'o',
	2 => 'y',
	3 => 'g',
	4 => 'b',
	5 => 'v',
];

function distanceToNext(string $current, string $next, array $waypoints): int {
	if ($current === $next) {
		return 6;
	}
	$currentPosition = array_keys($waypoints, $current)[0];
	$nextPosition = array_keys($waypoints, $next)[0];
	if ($currentPosition < $nextPosition) {
		return $nextPosition - $currentPosition;
	}
	return 6 - ($currentPosition - $nextPosition);
}

function totalDistance(string $waypoint, array $waypoints): int {
	$distance = 0;
	$wp = [];
	foreach (str_split('r' . $waypoint) as $char) {
		$wp[] = $char;
	}
	for ($i = 0; $i < count($wp) - 1; $i++) {
		$distance += distanceToNext($wp[$i], $wp[$i+1], $waypoints);
	}
	return $distance;
}


dump( 'distance for roygbv:' . totalDistance('roygbv', $waypoints));
dump( 'distance for vbgyor:' . totalDistance('vbgyor', $waypoints));
dump( 'distance for vvvvvv:' . totalDistance('vvvvvv', $waypoints));
dump( 'distance for long input:' . totalDistance('googgrgorgvogbbgvgrgbogrvrbgogrgbvgovorbggogrvgvorogroogrorggovvbrggobogogoorovorgoovoooorvgvgbbovggbgrrggorgvorrbrvogrbgbrrobvvggbogoggrbgooggbvrborgvogbbobboogooororrggoobbrooogovggbgovgooobooggobrvobgoovvgbogboovvggogoggboobggobrobgrroobovrbvborbogovvroogbggvbbbggovobgbbrrvrbvvoovbgbgbggobvbbgggbrgogoroooooovrrgbrobggvroggbggorogbrgrogooroggbvorgggbvvorggoboooboogrvggggbovogvvbggrgovgggggvrrgoovgrrrbvvrggovgggoggbobborgvvgogrgoogogroovgggrgggoorgvogrgovgoggrggrgvooggoovobbgbbvvovgvbgbrovorogvobbborgogggrborbbvgbbvvgoovggvgbrgobbrbogbobbrvgrgvrovvvbbvvgvgboooggvrrvggogbogbgrooogoobvrbovgggbgvbvvgoovrggorgggvooggoovbgoobrbovrgobgbbrvgovrgbogobgobrrvvgvrvrboroobbrvvgrovobbgoogbrrggbggbgrbrbobggvovbgggovvgvoooggvobvgbvgrgbgbgboogobogggrobgovgovgvorogggrrbroggogrgrobrggovoggorrrbrgrgggbovvgvbroggrvgogoboogoogbvbobobbgborgggvbgoogbvgbgobvroovogobovgbvrbbbbrbgogggbbvvrgbrooovbvbbrggrobvgorogvgrgobogbrvggrrbrvbggbvoggvgrrrobb', $waypoints));


function rearrangeString(string $way): string {
	$count = count_chars($way);
	$count = array_filter($count, fn($char) => $char !== 0);
	foreach ($count as $key => $char) {
		$c[chr($key)] = $char;
	}
	return str_repeat('r',$c['r'] ?? 0) . str_repeat('v',$c['v'] ?? 0) . str_repeat('b',$c['b'] ?? 0) .str_repeat('g',$c['g'] ?? 0) .str_repeat('o',$c['o'] ?? 0);
}

$orderedString = rearrangeString('googgrgorgvogbbgvgrgbogrvrbgogrgbvgovorbggogrvgvorogroogrorggovvbrggobogogoorovorgoovoooorvgvgbbovggbgrrggorgvorrbrvogrbgbrrobvvggbogoggrbgooggbvrborgvogbbobboogooororrggoobbrooogovggbgovgooobooggobrvobgoovvgbogboovvggogoggboobggobrobgrroobovrbvborbogovvroogbggvbbbggovobgbbrrvrbvvoovbgbgbggobvbbgggbrgogoroooooovrrgbrobggvroggbggorogbrgrogooroggbvorgggbvvorggoboooboogrvggggbovogvvbggrgovgggggvrrgoovgrrrbvvrggovgggoggbobborgvvgogrgoogogroovgggrgggoorgvogrgovgoggrggrgvooggoovobbgbbvvovgvbgbrovorogvobbborgogggrborbbvgbbvvgoovggvgbrgobbrbogbobbrvgrgvrovvvbbvvgvgboooggvrrvggogbogbgrooogoobvrbovgggbgvbvvgoovrggorgggvooggoovbgoobrbovrgobgbbrvgovrgbogobgobrrvvgvrvrboroobbrvvgrovobbgoogbrrggbggbgrbrbobggvovbgggovvgvoooggvobvgbvgrgbgbgboogobogggrobgovgovgvorogggrrbroggogrgrobrggovoggorrrbrgrgggbovvgvbroggrvgogoboogoogbvbobobbgborgggvbgoogbvgbgobvroovogobovgbvrbbbbrbgogggbbvvrgbrooovbvbbrggrobvgorogvgrgobogbrvggrrbrvbggbvoggvgrrrobb');
dump('superlong distance:' . totalDistance($orderedString, $waypoints));

