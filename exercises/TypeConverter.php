<?php

namespace Exercises;

class TypeConverter
{
    public function convertToBool(mixed $variable): bool
    {
        return (bool)$variable;
    }
    public function convertToInt(mixed $variable):int
    {
        return (int)$variable;
    }
    public function convertToFloat(mixed $variable):float
    {
        return (float)$variable;
    }
    public function convertToString(mixed $variable):string
    {
        return (string) $variable;
    }
    
}