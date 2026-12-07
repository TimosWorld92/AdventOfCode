<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/grid.txt');
$lines = preg_split("/\r\n|\n|\r/", $input);
$connections = [];
foreach ($lines as $key => $line) {
    $dashPosition = strpos($line, '-');
    if ($dashPosition !== false) {
        $coordinate1 = substr($line, 0, $dashPosition);
        $coordinates2 = explode(',', substr($line, $dashPosition + 1));
        foreach ($coordinates2 as $c2) {
            $connections[$coordinate1][] = $c2;
            $connections[$c2][] = $coordinate1;
        }
    }
}
$middle = $border = $edge = $rest = [];
foreach ($connections as $key => $connection) {
    if (count($connection) === 4) {
        $middle[] = $key;
    }
    else if (count($connection) === 3) {
        $border[] = $key;
    }
    else if (count($connection) === 2) {
        $edge[] = $key;
    }
    else {
        $rest[] = $key;
    }
}
dump('Mittelteile:' . count($middle));
dump('Kantenteile:' . count($border));
dump('Eckenteile:' . count($edge));
dump(count($connections));

$datagrid = [];
$datagrid[0][] = $edge[0];
$datagrid[0][] = $connections[$edge[0]][0];

function makeFirstRow(array $datagrid, array $connections, array $border, array $edge): array {
    while(true) {
        $lastArrayKey = array_key_last($datagrid[0]);
        $lastPiece = $datagrid[0][$lastArrayKey];
        foreach ($connections[$lastPiece] as $piece) {
            if (in_array($piece, $border) && !in_array($piece, $datagrid[0])) {
                $datagrid[0][$lastArrayKey+1] = $piece;
                break;
            }
        }
        if ($lastArrayKey === array_key_last($datagrid[0])) {
            foreach ($connections[$lastPiece] as $piece) {
                if (in_array($piece, $edge) && !in_array($piece, $datagrid[0])) {
                    $datagrid[0][$lastArrayKey+1] = $piece;
                    break;
                }
            }
            return $datagrid;
        }
    }
}

function makeRow(int $row, array $datagrid, array $connections, array $middle,  array $border): array {
    $piece = $datagrid[$row-1][0];
    $usedPieces = [];
    foreach($datagrid as $rows) {
        $usedPieces = array_merge($rows, $usedPieces);
    }

    foreach($connections[$piece] as $connection) {
        if (!in_array($connection, $usedPieces)) {
            $datagrid[$row][0] = $connection;
            $usedPieces = array_merge([$connection], $usedPieces);
        }
    }

    while(true) {
        $lastArrayKey = array_key_last($datagrid[$row]);
        $lastPiece = $datagrid[$row][$lastArrayKey];
        foreach ($connections[$lastPiece] as $piece) {
            if (in_array($piece, $middle) &&
                in_array($datagrid[$row-1][$lastArrayKey+1], $connections[$piece]) &&
                !in_array($piece, $usedPieces)
            ) {
                $datagrid[$row][$lastArrayKey+1] = $piece;
                $usedPieces = array_merge([$piece], $usedPieces);
                break;
            }
        }
        if ($lastArrayKey === array_key_last($datagrid[$row])) {
            foreach ($connections[$lastPiece] as $piece) {
                if (in_array($piece, $border) && !in_array($piece, $datagrid[$row])) {
                    $datagrid[$row][$lastArrayKey+1] = $piece;
                    break;
                }
            }
            return $datagrid;
        }
    }
}

function makeLastRow(array $datagrid, array $connections, array $border, array $edge) {
    $row = 40;
    foreach($connections[$datagrid[$row-1][0]] as $connection) {
        if (in_array($connection, $edge)) {
            $datagrid[$row][0] = $connection;
        }
    }

    while(true) {
        $lastArrayKey = array_key_last($datagrid[40]);
        $lastPiece = $datagrid[40][$lastArrayKey];
        foreach ($connections[$lastPiece] as $piece) {
            if (in_array($piece, $border) && !in_array($piece, $datagrid[40])) {
                $datagrid[40][$lastArrayKey+1] = $piece;
                break;
            }
        }
        if ($lastArrayKey === array_key_last($datagrid[40])) {
            foreach ($connections[$lastPiece] as $piece) {
                if (in_array($piece, $edge) && !in_array($piece, $datagrid[40])) {
                    $datagrid[40][$lastArrayKey+1] = $piece;
                    break;
                }
            }
            return $datagrid;
        }
    }
}


$datagrid = makeFirstRow($datagrid, $connections, $border, $edge);
for ($i = 1; $i < 40; ++$i) {
    $datagrid = makeRow($i, $datagrid, $connections, $middle, $border);
}
$datagrid = makeLastRow($datagrid, $connections, $border, $edge);

dump($datagrid);
dump('Mittelteil:' . $datagrid[20][20]);

function findPosition(int $id, array $datagrid): array|false {
    foreach ($datagrid as $rowIndex => $row) {
        foreach ($row as $columnIndex => $piece) {
            if ($piece == $id) {
                return [$columnIndex + 20, $rowIndex + 26];
            }
        }
    }
    return false;
}

dump(findPosition(1, $datagrid));
dump(findPosition(2, $datagrid));
dump(findPosition(3, $datagrid));
dump(findPosition(2026, $datagrid));