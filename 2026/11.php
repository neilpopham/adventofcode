<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(11);

$data = $input->lines()->raw();

$acc = 2026;

$op = [
    '>' => fn($v1, $v2) => $v1 > $v2,
    '<' => fn($v1, $v2) => $v1 < $v2,
];

foreach ($data as $line) {
    if (preg_match('/acc = acc \+ ([\-\d]+)( if acc ([<>]) ([\-\d]+))*/', $line, $matches)) {
        if (count($matches) == 5 && false === $op[$matches[3]]($acc, $matches[4])) {
            continue;
        }
        $acc += $matches[1];
    } elseif (preg_match('/acc = ([\-\d]+) - acc( if acc ([<>]) ([\-\d]+))*/', $line, $matches)) {
        if (count($matches) == 5 && false === $op[$matches[3]]($acc, $matches[4])) {
            continue;
        }
        $acc = $matches[1] - $acc;
    }
}

print $acc . "\n";
