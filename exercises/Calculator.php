<?php

declare(strict_types=1);

namespace Exercises;

use InvalidArgumentException;

/**
 * Clase Calculator
 * * Implementa operaciones aritméticas básicas con tipado fuerte
 * y manejo de excepciones.
 */
class Calculator
{
    /**
     * Suma dos números decimales.
     */
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    /**
     * Resta el segundo número del primero.
     */
    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    /**
     * Multiplica dos números decimales.
     */
    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    /**
     * Divide el primer número entre el segundo.
     * * @throws InvalidArgumentException Si el divisor es cero.
     */
    public function divide(float $a, float $b): float
    {
        if ($b == 0.0) {
            throw new InvalidArgumentException('División por cero no permitida');
        }

        return $a / $b;
    }
}