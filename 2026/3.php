<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(3);

$data = $input->lines();

$trees = [];
$treesbyx = [];
foreach ($data as $y => $row) {
    $row = str_split($row);
    foreach ($row as $x => $value) {
        if ($value =='#') {
            if (!isset($trees[$y])) {
                $trees[$y] = [];
            }
            $trees[$y][$x] = 1;
            if (!isset($treesbyx[$x])) {
                $treesbyx[$x] = [];
            }
            $treesbyx[$x][$y] = 1;
        }
    }
}

$total = 0;
foreach ($trees as $y0 => $row) {
    foreach (array_keys($row) as $x0) {
        foreach (array_keys($trees[$y0]) as $x1) {
            if ($x1 > $x0) {
                foreach(array_keys($treesbyx[$x1]) as $y1) {
                    if ($y1 > $y0) {
                        if (isset($trees[$y1][$x0])) {
                            if ($x1 - $x0 == $y1 - $y0) {
                                $total++;
                            }
                        }
                    }
                }
            }
        }
    }
}
print $total . "\n";

foreach ($trees as $y0 => $row) {
    foreach (array_keys($row) as $x0) {
        foreach ($trees as $y1 => $row2) {
            foreach (array_keys($row2) as $x1) {
                if ($x1 > $x0) {
                    $dx = $x1 - $x0;
                    $dy = $y1 - $y0;
                    if ($dy > 0) {
                        $x2 = $x1 - $dy;
                        $y2 = $y1 + $dx;
                        if (isset($trees[$y2][$x2])) {
                            $x3 = $x2 - $dx;
                            $y3 = $y2 - $dy;
                            if (isset($trees[$y3][$x3])) {
                                $total++;
                            }
                        }
                    }
                }
            }
        }
    }
}
print $total . "\n";
