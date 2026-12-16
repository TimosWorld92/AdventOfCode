<?php

declare(strict_types=1);
$input = file_get_contents(__DIR__ . '/regionsBig.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$regions = [];
$i = 0;
foreach ($lines as $key => $line) {
    if (empty(str_split($line))) {
        $i++;
        continue;
    }
    foreach (str_split($line) as $char) {
        $regions[$i][$key][] = $char;
    }
}

#dump($regions);
dump(getRegionNumberOfSteps($regions));

function getRegionNumberOfSteps(array $region): array|string|int {
    global $solution;
    $startingPositions = findStartingPositions($region);
    foreach ($startingPositions as $regionIndex => $startPosition) {
        $pathLengths = [];
        foreach ($startPosition as $sp) {
            getPossiblePath($regionIndex, $region, [$sp], []);
            dump($solution);
            $pathLength = 999999999999;
            foreach($solution as $path) {
                $pathLength = min(count($path) - 1, $pathLength);
            }
            $pathLengths[] = $pathLength;
            $solution = [];
        }
        $regionLength[] = array_sum($pathLengths);

    }
    return array_product($regionLength);
}

function getPossiblePath(int $regionIndex, array $region, array $path, array $alreadyVisited): ?array {
    global $solution;
    $nextPoints = findPossibleNextPoints($path[array_key_last($path)], $regionIndex, $region, $alreadyVisited);
    if (count($nextPoints) === 1) {
        $path[] = $nextPoints[0];
        $alreadyVisited[] = $nextPoints[0];
        if ($region[$regionIndex][$nextPoints[0]['x']][$nextPoints[0]['y']] == 'S') {
            dump('solution');
            $solution[] = $path;
            return $path;
        }
        $path = getPossiblePath($regionIndex, $region, $path, $alreadyVisited);
    } elseif (count($nextPoints) > 1) {
        $pathToSplit = $path;
        foreach ($nextPoints as $nextPoint) {
            $possiblePath = $pathToSplit;
            $possiblePath[] = $nextPoint;
            $alreadyVisitedPossiblePath = $alreadyVisited;
            $alreadyVisitedPossiblePath[] = $nextPoint;
            if ($region[$regionIndex][$nextPoint['x']][$nextPoint['y']] == 'S') {
                $solution[] = $path;
                return $possiblePath;
            }
            getPossiblePath($regionIndex, $region, $possiblePath, $alreadyVisitedPossiblePath);
        }
    } else {
        if ($region[$regionIndex][$path[array_key_last($path)]['x']][$path[array_key_last($path)]['y']] == 'S') {
            $solution[] = $path;
        }
        return $path;
    }
    return $path;
}



function findPossibleNextPoints(mixed $startPosition, int $regionIndex, array $region, array $alreadyVisited): array {
    $possiblePoints = $pp = [];
    if (in_array($region[$regionIndex][$startPosition['x'] - 1][$startPosition['y']], [ '.', 'S'])) {
        $possiblePoints[] = ['x' => $startPosition['x'] - 1, 'y' => $startPosition['y']];
    }
    if (in_array($region[$regionIndex][$startPosition['x'] + 1][$startPosition['y']], [ '.', 'S'])) {
            $possiblePoints[] = ['x' => $startPosition['x'] + 1, 'y' => $startPosition['y']];
    }
    if (in_array($region[$regionIndex][$startPosition['x']][$startPosition['y'] - 1], ['.', 'S'])) {
        $possiblePoints[] = ['x' => $startPosition['x'], 'y' => $startPosition['y'] - 1];
    }
    if (in_array($region[$regionIndex][$startPosition['x']][$startPosition['y'] + 1], ['.', 'S'])) {
        $possiblePoints[] = ['x' => $startPosition['x'], 'y' => $startPosition['y'] + 1];
    }
    foreach ($possiblePoints as $possiblePoint) {
        if (in_array($possiblePoint, $alreadyVisited)) {
            continue;
        }
        $pp[] = $possiblePoint;
    }
    return $pp ?? [];
}

function findStartingPositions(array $regions): array {
    $startingPositions = [];
    foreach ($regions as $index => $region) {
        foreach ($region as $rowKey => $row) {
            foreach ($row as $columnKey => $column) {
                if ($column === '@') {
                    $startingPositions[$index][] = ['x' => $rowKey, 'y' => $columnKey];
                }
            }
        }
    }
    return $startingPositions;
}

