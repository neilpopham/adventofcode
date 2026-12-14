<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(10);

$data = $input->lines();

$raw = [];
$i = 0;
foreach ($data as $row) {
    if (empty($row)) {
        $i++;
        continue;
    }
    $raw[$i][] = str_split($row);
}

$grids = [];
$robots = [];

foreach ($raw as $i => $data) {
    foreach ($data as $y => $row) {
        foreach ($row as $x => $v) {
            if ($v == '@') {
                $data[$y][$x] = '.';
                $robots[$i][] = [$x, $y];
            }
        }
    }
    $grids[$i] = new AdventOfCode\Grid($data);
}

$s = [];
$paths = [];
$total = 1;
foreach ($grids as $i => $grid) {
    $sum = 0;
    foreach ($robots[$i] as $r => $robot) {
        $queue = [$robot + [2 => 0, 3 => []]];
        $seen = new AdventOfCode\Set();
        while ($queue) {
            usort($queue, fn($a, $b) => $b[2] <=> $a[2]);
            [$x, $y, $d, $path] = array_pop($queue);
            $seen->add("{$x}|{$y}");

            if ($grid->cell($x, $y) == 'S') {
                $sum += count($path);
                $s[$i][$r] = [$x, $y];
                $paths[$i][$r] = $path;
                break;
            }

            foreach ([[0, -1], [1, 0], [0, 1], [-1, 0]] as $o) {
                $nx = $x + $o[0];
                $ny = $y + $o[1];
                if (!$seen->has("{$nx}|{$ny}") && $grid->cell($nx, $ny, '#') != '#') {
                    $queue[] = [$nx, $ny, $d + 1, array_merge($path, [[$x, $y]])];
                }
            }
        }
    }
    $total *= $sum;
}

print $total . "\n";
