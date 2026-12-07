<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(7);

$data = $input->lines();

define('AT', 1);
define('OFFSET', 2);
define('BETWEEN', 3);

$instructions = [];

foreach ($data as $line) {
    if (preg_match('/([A-Z]+) is between ([A-Z]+) and ([A-Z]+)/', $line, $matches)) {
        array_shift($matches);
        $key = array_shift($matches);
        $instructions[$key] = array_merge([BETWEEN], $matches);
    } elseif (preg_match('/([A-Z]+) is at (\d+),(\d+)/', $line, $matches)) {
        array_shift($matches);
        $key = array_shift($matches);
        $instructions[$key] = array_merge([AT], $matches);
    } elseif (preg_match('/([A-Z]+) is ([+\-\d]+),([+\-\d]+) from ([A-Z]+)/', $line, $matches)) {
        array_shift($matches);
        $key = array_shift($matches);
        $instructions[$key] = array_merge([OFFSET], $matches);
    }
}

function process($key)
{
    global $instructions;
    switch ($instructions[$key][0]) {
        case BETWEEN:
            $c1 = process($instructions[$key][1]);
            $c2 = process($instructions[$key][2]);
            $nx = $c1[0] + ($c2[0] - $c1[0]) / 2;
            $ny = $c1[1] + ($c2[1] - $c1[1]) / 2;
            $instructions[$key] = [AT, $nx, $ny];
            return [$nx, $ny];
            break;
        case AT:
            return [$instructions[$key][1], $instructions[$key][2]];
            break;
        case OFFSET:
            $coords = process($instructions[$key][3]);
            $nx = $instructions[$key][1] + $coords[0];
            $ny = $instructions[$key][2] + $coords[1];
            $instructions[$key] = [AT, $nx, $ny];
            return [$nx, $ny];
            break;
    }
}

$coords = process('SHOVEL');
print "{$coords[0]},{$coords[1]}\n";
