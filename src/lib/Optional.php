<?php

declare(strict_types=1);

namespace lib;

use Exception;
use InvalidStateException;

/**
 * @template T
 */
final class Optional {
    /** @var ?T */
    private $value;

    /**
     * @param T $value
     */
    private function __construct($value) {
        $this->value = $value;
    }

    public function get() {
        if ($this->value === null) {
            throw new InvalidStateException("Optional is empty");
        }

        return $this->value;
    }

    public function isEmpty(): bool {
        return $this->value === null;
    }

    public function ifPresent(callable $callback): Optional {
        if ($this->value === null) {
            return $this;
        }

        $callback($this->value);
        return $this;
    }

    public function ifAbsent(callable $callback): Optional {
        if ($this->value !== null) {
            return $this;
        }

        $callback();
        return $this;
    }

    public function orElse($value) {
        return $this->value ?? $value;
    }

    public function orElseGet(callable $callback) {
        return $this->value ?? $callback();
    }

    public function orElseThrow(Exception $exception) {
        if ($this->value === null) {
            throw $exception;
        }

        return $this->value;
    }

    /**
     * @param T $value
     * @return Optional<T>
     */
    public static function of($value) {
        return new Optional($value);
    }

    public static function empty() {
        return new Optional(null);
    }
}