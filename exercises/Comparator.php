<?php

namespace Exercises;

class Comparator
{
    public function strictEquals(mixed $a, mixed $b): bool
    {
        return $a === $b;
    }
    public function looseEquals(mixed $a, mixed $b): bool
    {
        return $a == $b;
    }
}