<?php

require 'libs/api.php';

$input = new AdventOfCode()->input(8)->raw();

$width = 25;
$height = 6;

$data = array_chunk(str_split($input, $width), $height);

$min = [PHP_INT_MAX, null];
foreach ($data as $image => $rows) {
    $img = implode('', $rows);
    $count = count_chars($img, 1);
    if ($count[48] < $min[0]) {
        $min = [$count[48], $count];
    }
}

print( $min[1][49] * $min[1][50]) . "\n";

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $layer = 0;
        do {
            $col = $data[$layer][$y][$x];
            $layer++;
        } while ($col == 2);
        print $col == 1 ? '@' : ' ';
    }
    print "\n";
}
