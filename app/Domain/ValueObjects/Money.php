<?php

namespace App\Domain\ValueObjects;

use InvalidArgumentException;

class Money {
    public function __construct(
        public int $amount,
        public Currency $currency
    ) {}


    public function add(Money $other): self {
        if ($this->currency->code !== $other->currency->code) {
            throw new InvalidArgumentException('You cannot mix different currencies.');
        }
        return new self($this->amount + $other->amount, $this->currency);
    }


    public function subtract(Money $other): self {
        if ($this->currency->code !== $other->currency->code) {
            throw new InvalidArgumentException("Currencies must match.");
        }

        if ($this->amount < $other->amount) {
            throw new \InvalidArgumentException('Insufficient funds.');
        }

        return new self($this->amount - $other->amount, $this->currency);
    }


}
