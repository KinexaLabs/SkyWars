<?php

declare(strict_types=1);

namespace lib;

interface Collection extends \IteratorAggregate, \Countable {
    public function type(): string;
    public function all(): array;
    public function get(int $index);
    public function first();
    public function last();
    public function count(): int;
    public function isEmpty(): bool;
    public function add($element);
    public function contains(int $index): bool;
    public function containsElement($element): bool;
    public function remove(int $index);
    public function removeElement($element);
    public function clear();
    public function toArray(): array;
    public function map(callable $callback): Collection;
    public function filter(callable $callback): Collection;
    public function each(callable $callback): Collection;
}
