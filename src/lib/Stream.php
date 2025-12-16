<?php

declare(strict_types=1);

namespace lib;

final class Stream {
    private $array;

    private function __construct(array &$array) {
        $this->array = $array;
    }

    public function forEach(callable $callback): Stream {
        foreach ($this->array as $index => $element) {
            $callback($index, $element);
        }

        return $this;
    }

    public function filter(callable $callback): Stream {
        foreach ($this->array as $index => $element) {
            if ($callback($index, $element)) {
                continue;
            }

            unset($this->array[$index]);
        }

        return $this;
    }

    public function map(callable $callback): Stream {
        foreach ($this->array as $index => $element) {
            list($newIndex, $newElement) = $callback($index, $element);

            unset($this->array[$index]);
            $this->array[$newIndex] = $newElement;
        }

        return $this;
    }

    public function limit(int $elements): Stream {
        array_splice($this->array, $elements);

        return $this;
    }

    public function skip(int $elements): Stream {
        array_splice($this->array, 0, $elements);

        return $this;
    }

    public function keys(): Stream {
        $this->array = array_keys($this->array);
        
        return $this;
    }

    public function values(): Stream {
        $this->array = array_values($this->array);
        
        return $this;
    }

    public function size(): int {
        return count($this->array);
    }

    public function first(): Optional {
        if ($this->size() !== 0) {
            $firstKey = array_keys($this->array)[0];

            return Optional::of($this->array[$firstKey]);
        }

        return Optional::empty();
    }

    public function last(): Optional {
        if ($this->size() !== 0) {
            $lastKey = array_pop(array_keys($this->array));

            return Optional::of($this->array[$lastKey]);
        }

        return Optional::empty();
    }

    public function collect(callable $callback): array {
        return $callback($this->array);
    }

    public function toArray(): array {
        return $this->array;
    }

    public static function of(array $array): Stream {
        return new Stream($array);
    }

    public static function ofReference(array &$array): Stream {
        return new Stream($array);
    }
}