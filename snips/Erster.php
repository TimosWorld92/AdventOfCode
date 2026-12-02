<?php

declare(strict_types=1);

$input = file_get_contents(__DIR__ . '/numbers.txt');
$numbers = preg_replace('/\s+/', '', $input);
$zahlen = [];

for ($i = 0; $i<=2000; $i++) {
	$number = substr($numbers, $i * 3, 3);
	if (!empty($number)) {
		$zahlen[] = $number;
	}
}

$count = [];

foreach ($zahlen as $eintrag) {
	if (array_key_exists($eintrag, $count)) {
		$count[$eintrag] += 1;
	} else {
		$count[$eintrag] = 1;
	}
}

arsort($count);

$first = array_key_first($count);
unset($count[$first]);
$second = array_key_first($count);
unset($count[$second]);
$third = array_key_first($count);
dump($first);
dump($second);
dump($third);
dump($first * $second * $third);

asort($count);
$first = array_key_first($count);
unset($count[$first]);
$second = array_key_first($count);
unset($count[$second]);
$third = array_key_first($count);
dump($first);
dump($second);
dump($third);
dump($first * $second * $third);

echo '<p>Hallo Welt! 👋</p>';
