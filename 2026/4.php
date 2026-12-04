<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(4);

$data = $input->lines()->raw();

function get_length(string $line): int
{
    $max = strlen($line);
    for ($len = 2; $len < $max; $len++) {
        for ($i = 1; $i <= $len; $i++) {
            $pos = $i - 1;
            $char = $line[$pos];
            $pos += $len;
            while ($current = $line[$pos] ?? false) {
                if (!in_array($current, ['?', $char])) {
                    if ($char !== '?') {
                        continue 3;
                    }
                    $char = $current;
                }
                $pos += $len;
            }
        }
        return $len;
    }
    return $max;
}

$total = 0;
foreach ($data as $line) {
    $counts = count_chars($line, 1);

    if (count($counts) === 1 || (count($counts) === 2 && ($counts[63] ?? false))) {
        $total += 1;
        continue;
    }

    $total += get_length($line);
}

print $total . "\n";

$total = get_length(implode('', $data));

print $total . "\n";
