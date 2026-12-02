<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(2);

$data = $input->after('str_split');

function parse(array $program): int
{
    $position = array_flip(str_split('roygbv'));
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

$position = array_flip(str_split('oygbvr'));
usort(
    $data,
    function (string $a, string $b) use ($position): int
    {
        return $position[$b] <=> $position[$a];
    }
);

print parse($data) . "\n";
