<?php

namespace Exercises;

class TypeIdentifier
{
    public function getDataType(mixed $variable):string
    {
        //return gettype($variable);
        
        $tipo = gettype($variable);
        return $tipo;
    }
}