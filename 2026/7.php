<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(7);

$data = $input->lines();

define('AT', 1);
define('OFFSET', 2);
define('BETWEEN', 3);

$keys = [];
foreach ($data as $line) {
    if (preg_match('/([A-Z]+) is between ([A-Z]+) and ([A-Z]+)/', $line, $matches)) {
        array_shift($matches);
        $key = array_shift($matches);
        $keys[$key][] = array_merge([BETWEEN], $matches);
    } elseif (preg_match('/([A-Z]+) is at (\d+),(\d+)/', $line, $matches)) {
        array_shift($matches);
        $key = array_shift($matches);
        $keys[$key][] = array_merge([AT], $matches);
    } elseif (preg_match('/([A-Z]+) is ([+\-\d]+),([+\-\d]+) from ([A-Z]+)/', $line, $matches)) {
        array_shift($matches);
        $key = array_shift($matches);
        $keys[$key][] = array_merge([OFFSET], $matches);
    }
}

foreach ($keys as $key => $instructions) {
    foreach ($instructions as $instruction) {
        if ($instruction[0] == OFFSET) {
            [$k, $ox, $oy] = [$instruction[3], $instruction[1] * -1, $instruction[2] * -1];
            if (!isset($keys[$k])) {
                $keys[$k][] = [OFFSET, $ox, $oy, $key];
            }
        }
    }
}

do {
    $changed = false;
    foreach ($keys as $k => $instructions) {
        foreach ($instructions as $i) {
            if ($i[0] == OFFSET && $keys[$i[3]][0][0] == AT) {
                $x = $i[1] + $keys[$i[3]][0][1];
                $y = $i[2] + $keys[$i[3]][0][2];
                $keys[$k] = [[AT, $x, $y]];
                $changed = true;
                break;
            } elseif ($i[0] == BETWEEN && ($keys[$i[1]][0][0] ?? 0) == AT && ($keys[$i[2]][0][0] ?? 0) == AT) {
                $c1 = [$keys[$i[1]][0][1], $keys[$i[1]][0][2]];
                $c2 = [$keys[$i[2]][0][1], $keys[$i[2]][0][2]];
                $x = $c1[0] + ($c2[0] - $c1[0]) / 2;
                $y = $c1[1] + ($c2[1] - $c1[1]) / 2;
                $keys[$k] = [[AT, $x, $y]];
                $changed = true;
                break;
            } elseif ($i[0] == AT && count($instructions) > 1) {
                foreach ($instructions as $s) {
                    if ($s[0] == OFFSET) {
                        if ($keys[$s[3]][0][0] !== AT) {
                            $x = $i[1] - $s[1];
                            $y = $i[2] - $s[2];
                            $keys[$s[3]] = [[AT, $x, $y]];
                            $changed = true;
                        }
                    } elseif ($s[0] == BETWEEN) {
                        foreach([1, 2] as $u) {
                            if (($keys[$s[$u]][0][0] ?? 0) == AT) {
                                $dx = $i[1] - $keys[$s[$u]][0][1];
                                $dy = $i[2] - $keys[$s[$u]][0][2];
                                $x = $i[1] + $dx;
                                $y = $i[2] + $dy;
                                $keys[$s[$u == 1 ? 2 : 1]] = [[AT, $x, $y]];
                                $changed = true;
                            }
                        }
                    }
                }
                $keys[$k] = [$i];
                $changed = true;
                break;
            }
        }
    }
} while ($changed);

print "{$keys['SHOVEL'][0][1]},{$keys['SHOVEL'][0][2]}\n";
