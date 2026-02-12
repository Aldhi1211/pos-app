<?php

namespace App\Domain\Common\ValueObjects;

final class Quantity
{
    private string $value; // pakai string untuk bc math (presisi)

    public function __construct(string $value)
    {
        if (bccomp($value, '0', 3) < 0) {
            throw new \InvalidArgumentException("Quantity cannot be negative");
        }
        $this->value = $value;
    }

    public function add(Quantity $other): self
    {
        return new self(bcadd($this->value, $other->value, 3));
    }

    public function subtract(Quantity $other): self
    {
        if (bccomp($this->value, $other->value, 3) < 0) {
            throw new \LogicException("Quantity underflow");
        }
        return new self(bcsub($this->value, $other->value, 3));
    }

    public function greaterThanZero(): bool
    {
        return bccomp($this->value, '0', 3) === 1;
    }

    public function isZero(): bool
    {
        return bccomp($this->value, '0', 3) === 0;
    }

    public function toString(): string
    {
        return $this->value;
    }
}
