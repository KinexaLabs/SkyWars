<?php

declare(strict_types=1);

namespace dev\kinexa\skywars\core;

use dev\kinexa\skywars\core\message\infrastructure\enum\Message;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;

final class SkyWarsPlugin extends PluginBase {
    public function onLoad() {
        $this->saveResource('messages.yml', !$this->isPhar());
    }

    public function onEnable() {
        Message::init((new Config($this->getDataFolder() . 'messages.yml'))->getAll());

        $this->getLogger()->info(Message::PLUGIN_LOADED()->build());
    }
}