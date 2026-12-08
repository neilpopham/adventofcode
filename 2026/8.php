<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(8);

preg_match('/Seed: (.+)\s+Password start: (\d+)\s+Password length: (\d+)/', $input->raw(), $matches);
[$_, $seed, $start, $length] = $matches;

function generate($seed, $start, $length)
{
    $required = $start + $length;
    $n = 1;
    do {
        $section = substr($seed, $n - 1, $n);
        $section = strrev($section);
        $seed .= $section;
        print "{$seed}\n";
        $n++;
    } while (strlen($seed) < $required);

    return substr($seed, $start - 1, $length);
}

$password = generate($seed, $start, $length);
print $password . "\n";
