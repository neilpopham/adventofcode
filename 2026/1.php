<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(1);

$data = $input->lines()->raw();

$counts = array_count_values($data);
arsort($counts);

$total = array_product(array_slice(array_keys($counts), 0, 3));
print $total . "\n";

$total = array_product(array_slice(array_keys($counts), -3, 3));
print $total . "\n";
