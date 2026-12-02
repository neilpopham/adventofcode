<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(2);

$data = str_split($input->raw());

define ('PATH', 'roygbv');

function parse(array $program): int
{
    $position = array_flip(str_split(PATH));
    $total = 0;
    $current = 0;
    foreach ($program as $next) {
        $new = $position[$next];
        $total += ($new > $current ? $new - $current : 6 - $current + $new);
        $current = $new;
    }
    return $total;
}

print parse($data) . "\n";

$position = array_flip(str_split(substr(PATH, 1) . substr(PATH, 0, 1)));
usort(
    $data,
    function ($a, $b) use ($position)
    {
        return $position[$b] <=> $position[$a];
    }
);

print parse($data) . "\n";
