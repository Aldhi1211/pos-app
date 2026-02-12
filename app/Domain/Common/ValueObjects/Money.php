<?php

namespace App\Domain\Common\ValueObjects;

final class Money
{
    private int $amount; // simpan dalam satuan terkecil (rupiah, tanpa desimal)

    public function __construct(int $amount)
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException("Money cannot be negative");
        }
        $this->amount = $amount;
    }

    public static function fromDecimal(string $decimal): self
    {
        // contoh: "12345.67" -> 1234567
        return new self((int) bcmul($decimal, '100'));
    }

    public function add(Money $other): self
    {
        return new self($this->amount + $other->amount);
    }

    public function subtract(Money $other): self
    {
        if ($this->amount < $other->amount) {
            throw new \LogicException("Money underflow");
        }
        return new self($this->amount - $other->amount);
    }

    public function multiply(int $qty): self
    {
        return new self($this->amount * $qty);
    }

    public function toInt(): int
    {
        return $this->amount;
    }

    public function toDecimal(): string
    {
        return bcdiv((string)$this->amount, '100', 2);
    }
}
