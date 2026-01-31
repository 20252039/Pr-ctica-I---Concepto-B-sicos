<?php

namespace Exercises;

class TypeChecker
{
    public function isBool(mixed $variable):bool{
        return is_bool($variable);
    }
    public function isInteger(mixed $variable):bool{
        return is_int($variable);
    }
    public function isFloat(mixed $variable):bool{
        return is_float($variable);
    }
    public function isString(mixed $variable):bool{
        return is_string($variable);
    }
    public function isArray(mixed $variable):bool{
        return is_array($variable);
    }
    public function isObject(mixed $variable):bool{
        return is_object($variable);
    }
    public function isNull(mixed $variable):bool{
        return is_null($variable);
    }
}