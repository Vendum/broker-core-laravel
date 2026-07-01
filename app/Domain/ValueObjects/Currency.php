<?php

namespace App\Domain\ValueObjects;

use InvalidArgumentException;

readonly class Currency {

    public string $code;
    public function __construct(string $code) {
        if (strlen($code) !== 3) {
            throw new InvalidArgumentException("Code currency must be 3 digits");
        }
        $this->code = strtoupper($code);
    }
}
