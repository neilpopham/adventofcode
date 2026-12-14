<?php

use AdventOfCode\Grid;

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(9);

$grid = new AdventOfCode\Grid($input->lines()->map(fn($x) => str_split($x)));

$pieces = [
    'F' => [0, 2, 2, 0],
    '7' => [0, 0, 2, 2],
    'L' => [2, 2, 0, 0],
    'J' => [2, 0, 0, 2],
    '-' => [0, 2, 0, 2],
    '|' => [2, 0, 2, 0],
    '#' => [0, 0, 0, 0],
    '.' => [1, 1, 1, 1],
];

function get_piece($connections)
{
    global $pieces;
    $connections = array_keys($connections);
    foreach ($pieces as $piece => $joins) {
        $joins = array_keys(array_filter($joins));
        if ($joins == $connections) {
            return $piece;
        }
    }
    return '.';
}

function get_cost($grid)
{
    $prices = ['|' => 2, '-' => 3, 'F' => 5, '7' => 7, 'L' => 11, 'J' => 13, '.' => 0, '#' => 0];
    $cost = 0;
    foreach ($grid->cells as $y => $row) {
        foreach ($row as $x => $c) {
            $cost += $prices[$c] * (1 + $y + $x * 1000);
        }
    }
    return $cost;
}

$empty = $grid->cells;
$changed = false;
do {
    $changed = false;
    $dots = $empty;
    foreach ($empty as $y => $row) {
        foreach ($row as $x => $c) {
            if ($c != '.') {
                continue;
            }
            $old = $c;
            $faces = [];
            $neighbours = [];
            foreach ([[0, -1], [1, 0], [0, 1], [-1, 0]] as $o) {
                $neighbours[] = $grid->cell($x + $o[0], $y + $o[1], '#');
            }
            foreach ($neighbours as $d => $p) {
                $faces[] = $pieces[$p][($d + 2) % 4];
            }
            foreach ([2, 1] as $priority) {
                $options = array_filter(
                    $faces,
                    function ($v) use ($priority) { return $v >= $priority; }
                );
                if (count($options) == 2) {
                    $c = get_piece($options);
                    break;
                }
            }
            if ($c !== $old) {
                $changed = true;
                $grid->set($x, $y, $c);
                unset($dots[$y][$x]);
            }
        }
    }
    $empty = $dots;
} while ($changed);

print get_cost($grid) . "\n";
