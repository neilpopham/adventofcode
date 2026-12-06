<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(6);

$data = array_map(
    fn($v) => [$v[0], explode(',', $v[1])],
    $input->lines()->regex('/(\d+)\-(.+)/')
);

$wires = [];
foreach ($data as [$id, $connections]) {
    foreach ($connections as $connection) {
        $wires[(int) $id][] = (int) $connection;
        $wires[(int) $connection][] = (int) $id;
    }
}

// Used to find the corners (those lights with only 2 wires)
// uasort($wires, function($a,$b) { return count($a) <=> count($b); });

// This is the correct corner for Part 2
$id = 1254;
$connections = $wires[$id];

$grid = new AdventOfCode\Grid();
$grid->set(0, 0, $id);
$seen = new AdventOfCode\Set([$id]);
$queue = [
    [$connections[0], 1, 0, 1, 0],
    [$connections[1], 0, 1, 0, 1]
];

while ($queue) {
    [$id, $x, $y, $dx, $dy] = array_pop($queue);
    $seen->add($id);
    foreach ($wires[$id] as $connection) {
        if ($seen->has($connection)) {
            continue;
        }
        $count = count($wires[$connection]);
        if ($count === 4) {
            $grid->set($x + $dy, $y + $dx, $connection);
            $seen->add($connection);
            continue;
        }
        $cx = $x + $dx;
        $cy = $y + $dy;
        $grid->set($cx, $cy, $connection);
        if ($count === 3) {
            $queue[] = [$connection, $cx, $cy, $dx, $dy];
        }
    }
}

for ($y = 1; $y < $grid->h() - 1; $y++) {
    for ($x = 1; $x < $grid->w(); $x++) {
        if (null === $id = $grid->cell($x, $y)) {
            continue;
        }
        $unseen = array_values(array_filter(
            $wires[$id],
            function ($w) use ($seen) {
                return !$seen->has($w);
            }
        ));
        if (count($unseen) == 1) {
            $seen->add($unseen[0]);
            $grid->set($x, $y + 1, $unseen[0]);
            if ($unseen[0] === 2026) {
                $part2 = ($x + 20) . ',' . ($y + 1 + 26);
            }
        } elseif (count($unseen) == 2) {
            [$a, $b] = $unseen;
            if (count($wires[$a]) == 4) {
                [$right = $b, $down = $a];
            } else {
                [$right = $a, $down = $b];
            }
            $grid->set($x + 1, $y, $right);
            $grid->set($x, $y + 1, $down);
            $seen->add($a);
            $seen->add($b);
        }
    }
}

$x = floor($grid->width / 2);
$y = floor($grid->height / 2);

print $grid->cell($x, $y) . "\n";

print $part2 . "\n";
