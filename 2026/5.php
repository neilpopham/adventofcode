<?php

require 'libs/aoc.php';

$input = new AdventOfCode\AdventOfCode()->input(5);

preg_match_all('/(?:\[)(.+?)(?:\])/', $input->raw(), $matches);
$data = $matches[1];

function append(int $current, int $value): int
{
    return $current == 0 ? $value : (int) "{$current}{$value}";
}

function multiply(int $current, int $value): int
{
    return $current == 0 ? 0 : (int) $current * $value;
}

function divide(int $current, int $value): int
{
    return $current == 0 ? 0 : (int) floor($current / $value);
}

function replace(int $current, int $old, int $new): int
{
    return (int) str_replace((string) $old, (string) $new, (string) $current);
}

function bksp(int $current): int
{
    $current = (string) $current;
    return strlen($current) == 1 ? 0 : (int) substr($current, 0, -1);
}

function operate(int $current, string $instruction): int
{
    if (preg_match('/^(\d)$/', $instruction, $matches)) {
        return append($current, $matches[1]);
    } elseif (preg_match('/^\*(\d)$/', $instruction, $matches)) {
        return multiply($current, $matches[1]);
    } elseif (preg_match('/^\/(\d)$/', $instruction, $matches)) {
        return divide($current, $matches[1]);
    } elseif (preg_match('/^(\d)\->(\d)$/', $instruction, $matches)) {
        return replace($current, $matches[1], $matches[2]);
    } elseif ($instruction === 'oct') {
        return decoct($current);
    } elseif ($instruction === 'bksp') {
        return bksp($current);
    }
}

$values = new AdventOfCode\Set();

foreach ($data as $o1) {
    foreach ($data as $o2) {
        foreach ($data as $o3) {
            $values->add(operate(operate(operate(0, $o1), $o2), $o3));
        }
    }
}

$total = array_sum($values->entries());
print $total . "\n";

$queue = [0];
$values = new AdventOfCode\Set($queue);

while ($queue) {
    $value = array_pop($queue);
    foreach ($data as $instruction) {
        $new = operate($value, $instruction);
        if ($new > 9999) {
            $new = $value;
        }
        if (false === $values->has($new)) {
            $values->add($new);
            $queue[] = $new;
        }
    }
}

$total = array_sum($values->entries());
print $total . "\n";
