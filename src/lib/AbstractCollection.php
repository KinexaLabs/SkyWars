<?php

declare(strict_types=1);

namespace lib;

use Traversable;

/**
 * @template T
 */
abstract class AbstractCollection implements Collection {
    /** @var T[] */
    protected $collection = [];

    public function all(): array {
        return $this->collection;
    }

    /**
     * @return ?T
     */
    public function get(int $index) {
        return $this->collection[$index] ?? null;
    }

    /**
     * @return ?T
     */
    public function first() {
        return array_shift($this->collection);
    }

    /**
     * @return ?T
     */
    public function last() {
        return array_pop($this->collection);
    }

    public function count(): int {
        return count($this->collection);
    }

    public function isEmpty(): bool {
        return empty($this->collection);
    }

    public function add($element) {
        $this->collection[] = $element;
    }

    public function contains(int $index): bool {
        return isset($this->collection[$index]);
    }

    public function containsElement($element): bool {
        return in_array($element, $this->collection, true);
    }

    public function remove(int $index) {
        if (!$this->contains($index)) {
            return;
        }

        unset($this->collection[$index]);
    }

    public function removeElement($element) {
        $index = array_search($element, $this->collection, true);
        $this->remove($index);
    }

    public function clear() {
        $this->collection = [];
    }

    /**
     * @return T[]
     */
    public function toArray(): array {
        return $this->collection;
    }

    /**
     * @return Collection<T>
     */
    public function map(callable $callback): Collection {
        return new Collection(array_map($callback, $this->collection));
    }

    /**
     * @return Collection<T>
     */
    public function filter(callable $callback): Collection {
        return new Collection(array_filter($this->collection, $callback));
    }

    /**
     * @return Collection<T>
     */
    public function each(callable $callback): Collection {
        foreach ($this->collection as $index => $element) {
            $callback($index, $element);
        }
        return $this;
    }

    public function getIterator(): Traversable {
        return (function () {
            while(list($key, $val) = each($this->collection)) {
                yield $key => $val;
            }
        })();
    }
}