<?php

declare(strict_types=1);

namespace lib;

final class Assert {
    public static function notNull($value, string $message) {
        if ($value === null) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notEmpty($value, string $message) {
        if (empty($value)) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notBlank($value, string $message) {
        if (trim($value) === '') {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notNegative($value, string $message) {
        if ($value < 0) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notZero($value, string $message) {
        if ($value === 0) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notEquals($value1, $value2, string $message) {
        if ($value1 === $value2) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notPossive($value, string $message) {
        if ($value > 0) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function notNegativeOrZero($value, string $message) {
        if ($value <= 0) {
            throw new \InvalidArgumentException($message);
        }
    }

    public static function check(bool $condition, string $message) {
        if (!$condition) {
            throw new \InvalidArgumentException($message);
        }
    }
}