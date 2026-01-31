<?php

namespace Exercises;

class StateChecker
{
    public function isSet(mixed $variable): bool
    {
        return isset($variable);
    }
    public function isEmpty(mixed $variable): bool
    {
        return empty($variable);
    }
}