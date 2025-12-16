<?php

declare(strict_types=1);

namespace dev\kinexa\skywars\core\message\infrastructure\enum;

use lib\AbstractEnum;
use lib\Assert;
use lib\Stream;

/**
 * @method static Message PLUGIN_LOADED()
 */
final class Message extends AbstractEnum {
    const PLUGIN_LOADED = 'PLUGIN_LOADED';

    /** @var array<string, string> */
    private static $messages = [];
    /** @var array<string, string> */
    private $replacements = [];

    public function withReplacements(array $replacements): self {
        $this->replacements = $replacements;
        return $this;
    }

    public function build(): string {
        $message = self::$messages[$this->value()];
        foreach ($this->replacements as $key => $value) {
            $message = str_replace('{' . $key . '}', $value, $message);
        }

        return $message;
    }

    public static function init(array $config) {
        $messages = Stream::of($config)
            ->map(function ($key, $message): array {
                Assert::check(is_string($key), 'Message key must be a string');

                if (is_array($message)) {
                    return [$key, implode("\n", $message)];
                }

                Assert::check(is_string($message), 'Message value must be a string or array');

                return [$key, $message];
            })->toArray();
        
        self::$messages = $messages;
    }
}