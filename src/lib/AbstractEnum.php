<?php

declare(strict_types=1);

namespace lib;

use BadMethodCallException;
use InvalidArgumentException;
use ReflectionClass;

/**
 * Base class for enum-like Value Objects in PHP 7.x.
 *
 * IMPORTANT FOR USERS OF THIS CLASS:
 *
 * PHP 7 does NOT support native enums. This implementation relies on:
 *  - class constants to define allowed values
 *  - __callStatic() to allow calls like MyEnum::FOO()
 *
 * ⚠️ HOWEVER:
 * IDEs (PhpStorm, VS Code, etc.) CANNOT infer magic static methods.
 *
 * Therefore, EVERY concrete enum class MUST declare @method annotations
 * for each enum value, for example:
 *
 *  /**
 *   * @method static UserStatus ACTIVE()
 *   * @method static UserStatus BANNED()
 *   * @method static UserStatus PENDING()
 *   *\/
 *  final class UserStatus extends AbstractEnum
 *  {
 *      public const ACTIVE  = 'active';
 *      public const BANNED  = 'banned';
 *      public const PENDING = 'pending';
 *  }
 *
 * Without these @method annotations:
 *  - The IDE will report errors
 *  - Autocompletion will not work
 *  - Return types will not be inferred
 *
 * This is NOT optional if you care about developer experience.
 */
abstract class AbstractEnum {
    /**
     * @var string|int
     */
    private $value;

    /**
     * Constructor is protected to prevent uncontrolled instantiation.
     *
     * @param string|int $value
     */
    protected final function __construct($value) {
        static::assertValidValue($value);
        $this->value = $value;
    }

    /**
     * Returns the underlying scalar value of the enum.
     *
     * @return string|int
     */
    public final function value() {
        return $this->value;
    }

    /**
     * Compares two enums by type and value.
     *
     * @param AbstractEnum $other
     * @return bool
     */
    public final function equals(AbstractEnum $other) {
        return get_class($this) === get_class($other)
            && $this->value === $other->value();
    }

    /**
     * Creates an enum instance from a scalar value.
     *
     * @param string|int $value
     * @return static
     */
    public final static function valueOf($value) {
        return new static($value);
    }

    /**
     * Returns all allowed values for the enum.
     *
     * @return array
     */
    public final static function values() {
        static $cache = [];

        $class = static::class;

        if (!isset($cache[$class])) {
            $ref = new ReflectionClass($class);
            $cache[$class] = array_values($ref->getConstants());
        }

        return $cache[$class];
    }

    /**
     * Handles static calls like MyEnum::FOO().
     *
     * This method relies on class constants and MUST be paired
     * with @method static annotations in the concrete enum class
     * for IDE support.
     *
     * @param string $name
     * @param array  $arguments
     * @return static
     */
    public final static function __callStatic($name, $arguments) {
        $ref = new ReflectionClass(static::class);
        $constants = $ref->getConstants();

        if (!isset($constants[$name])) {
            throw new BadMethodCallException(
                sprintf(
                    'No enum constant "%s" in %s',
                    $name,
                    static::class
                )
            );
        }

        return new static($constants[$name]);
    }

    /**
     * Validates that a value is allowed for this enum.
     *
     * @param string|int $value
     */
    private static function assertValidValue($value) {
        if (!in_array($value, static::values(), true)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Invalid value "%s" for enum %s',
                    $value,
                    static::class
                )
            );
        }
    }

    /**
     * String representation of the enum value.
     *
     * @return string
     */
    public final function __toString() {
        return (string) $this->value;
    }
}