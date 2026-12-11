<?php

declare(strict_types=1);
set_time_limit(600);
$input = file_get_contents(__DIR__ . '/mainboardtest3.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$mainboard = [];
foreach ($lines as $key => $line) {
	$i = 1;
	foreach (str_split(trim($line)) as $char) {
		$mainboard[$key+1][$i] = $char;
		$i++;
	}
}
dump(showOriginalMainboard($mainboard));
function repairMainboard(array $mainboard): array {
	$mainboard = fixEdges($mainboard);
    $mainboardBefore = $mainboard;
    $mainboardAfter = [];
    while ($mainboardBefore != $mainboardAfter) {
        $mainboardBefore = $mainboard;
        $mainboard1 = getLooseConnections($mainboardBefore);
        $mainboard = getHardConnections($mainboard1);
        $mainboardAfter = $mainboard;
    }
    return $mainboardAfter;
}

function getLooseConnections(array $mainboard): array {
    $mainboardSize = count($mainboard);
    $mainboardBefore = $mainboard;
    $mainboardAfter = [];
    while ($mainboardBefore != $mainboardAfter) {
        $mainboardBefore = $mainboard;
        foreach ($mainboard as $row => $line) {
            foreach ($line as $key => $char) {
                if (isEdgeTile((int)$key, (int)$row, $mainboardSize)) {
                    continue;
                }
                $topConnection = array_key_exists($row - 1, $mainboard)
                && in_array($char, ['|', 'L', 'J', '.'])
                && in_array($mainboard[$row - 1][$key], ['|', 'F', '7', '.']) ? 1 : 0;
                $downConnection = array_key_exists($row + 1, $mainboard)
                && in_array($char, ['|', 'F', '7', '.'])
                && in_array($mainboard[$row + 1][$key], ['|', 'L', 'J', '.']) ? 1 : 0;
                $rightConnection = array_key_exists($key + 1, $line)
                && in_array($char, ['-', 'F', 'L', '.'])
                && in_array($line[$key + 1], ['-', '7', 'J', '.']) ? 1 : 0;
                $leftConnection = array_key_exists($key - 1, $line)
                && in_array($char, ['-', '7', 'J', '.'])
                && in_array($line[$key - 1], ['-', 'F', 'L', '.']) ? 1 : 0;
                $mainboard = replacingConnections($topConnection, $downConnection, $leftConnection, $rightConnection, $mainboard, $row, $key);
            }
        }
        $mainboardAfter = $mainboard;
    }
    return $mainboard;
}

function replacingConnections(int $topConnection, int $downConnection, int $leftConnection, int $rightConnection, array $mainboard, int|string $row, int|string $key): array {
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
    return $mainboard;
}

function getHardConnections(array $mainboard): array {
    $mainboardSize = count($mainboard);
    $mainboardBefore = $mainboard;
    $mainboardAfter = [];
    while ($mainboardBefore != $mainboardAfter) {
        $mainboardBefore = $mainboard;
        foreach ($mainboard as $row => $line) {
            foreach ($line as $key => $char) {
                if (isEdgeTile((int)$key, (int)$row, $mainboardSize)) {
                    continue;
                }
                $topConnection = array_key_exists($row - 1, $mainboard)
                && in_array($char, ['|', 'L', 'J', '.'])
                && in_array($mainboard[$row - 1][$key], ['|', 'F', '7']) ? 1 : 0;
                $downConnection = array_key_exists($row + 1, $mainboard)
                && in_array($char, ['|', 'F', '7', '.'])
                && in_array($mainboard[$row + 1][$key], ['|', 'L', 'J']) ? 1 : 0;
                $rightConnection = array_key_exists($key + 1, $line)
                && in_array($char, ['-', 'F', 'L', '.'])
                && in_array($line[$key + 1], ['-', '7', 'J']) ? 1 : 0;
                $leftConnection = array_key_exists($key - 1, $line)
                && in_array($char, ['-', '7', 'J', '.'])
                && in_array($line[$key - 1], ['-', 'F', 'L']) ? 1 : 0;
                $mainboard = replacingConnections($topConnection, $downConnection, $leftConnection, $rightConnection, $mainboard, $row, $key);
            }
        }
        $mainboardAfter = $mainboard;
    }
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

function showOriginalMainboard(array $mainboard): string {
    $result = '';
    foreach ($mainboard as $row => $line) {
        $result .= implode('', $line);
        $result .= PHP_EOL;
    }
    return $result;
}

function getSumOfMainboard(array $mainboard): int {
    $timeArray = [
        '|' => 2,
        '-' => 3,
        'F' => 5,
        '7' => 7,
        'L' => 11,
        'J' => 13,
    ];
    $time = 0;
    foreach ($mainboard as $row => $line) {
        foreach ($line as $key => $char) {
            if (array_key_exists($char, $timeArray)) {
                $time += $timeArray[$char] * (1 + (1000 * ($key - 1)) + ($row - 1));
            }
        }
    }
    return $time;
}


function completeMainboard(array $mainboard): array {
    foreach ($mainboard as $row => $line) {
        foreach ($line as $key => $char) {
            if ($char !== '.') {
                continue;
            }
        }
    }
    return $mainboard;
}

function findPath(array $mainboard): array {
    $length = getLength($mainboard);

    for ($i = 1; $i <= $length; $i++) {
        $tile = $mainboard[$i][$i];
        $path[$i . '-' . $i] = [
            'row' => $i,
            'column' => $i,
            'tile' => $tile
        ];
        if ($tile == 'F') {
            $tile = $mainboard[$i][$i + 1];
            $path[$i . '-' . $i + 1] = [
                'row' => $i,
                'column' => $i + 1,
                'tile' => $tile
            ];
        }
        if ($tile == '-') {
            $tile = $mainboard[$i][$i + 1];
            $path[$i . '-' . $i + 1] = [
                'row' => $i,
                'column' => $i + 1,
                'tile' => $tile
            ];
        }
    }
    return $path;
}

function getLength(array $mainboard): int {
    $i = 0;
    foreach ($mainboard as $line) {
        foreach ($line as $char) {
            if ($char == '#') {
                $i++;
            }
        }
    }

    return array_key_last($mainboard) * array_key_last($mainboard[1]) -$i;
}




$mainboardRepaired = repairMainboard($mainboard);
dump(showOriginalMainboard($mainboardRepaired));
dump(getSumOfMainboard($mainboardRepaired));
dump(findPath($mainboardRepaired));


