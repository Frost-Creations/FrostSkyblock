<?php

declare(strict_types=1);

namespace dedou3d\NameplatePlugin;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\player\Player;
use pocketmine\utils\Config;
use pocketmine\utils\TextFormat;

class Main extends PluginBase implements Listener {

    private Config $data;

    private const STYLES = [
        "red"    => ["top" => "\u{E513}", "left" => "\u{E510}", "mid" => "\u{E511}", "right" => "\u{E512}", "name" => "Red Flower"],
        "blue"   => ["top" => "\u{E523}", "left" => "\u{E520}", "mid" => "\u{E521}", "right" => "\u{E522}", "name" => "Blue Flower"],
        "pink"   => ["top" => "\u{E533}", "left" => "\u{E530}", "mid" => "\u{E531}", "right" => "\u{E532}", "name" => "Pink Flower"],
        "yellow" => ["top" => "\u{E543}", "left" => "\u{E540}", "mid" => "\u{E541}", "right" => "\u{E542}", "name" => "Yellow Flower"]
    ];

    protected function onEnable(): void {
        @mkdir($this->getDataFolder());
        $this->data = new Config($this->getDataFolder() . "players.json", Config::JSON);
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    public function onJoin(PlayerJoinEvent $event): void {
        $player = $event->getPlayer();
        $this->updatePlayerNameplate($player);
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool {
        if (strtolower($command->getName()) !== "nameplate") {
            return false;
        }

        $sub = strtolower($args[0] ?? "help");

        switch ($sub) {
            case "set":
                if (!$sender->hasPermission("nameplate.admin")) {
                    $sender->sendMessage(TextFormat::RED . "You do not have permission to use this command.");
                    return true;
                }
                if (count($args) < 3) {
                    $sender->sendMessage(TextFormat::YELLOW . "Usage: /nameplate set <player> <red|blue|pink|yellow>");
                    return true;
                }
                $target = $this->getServer()->getPlayerExact($args[1]);
                if ($target === null) {
                    $sender->sendMessage(TextFormat::RED . "Player '" . $args[1] . "' not found or offline.");
                    return true;
                }
                $color = strtolower($args[2]);
                if (!isset(self::STYLES[$color])) {
                    $sender->sendMessage(TextFormat::RED . "Invalid style! Options: red, blue, pink, yellow.");
                    return true;
                }

                $this->data->set(strtolower($target->getName()), $color);
                $this->data->save();
                $this->updatePlayerNameplate($target);

                $sender->sendMessage(TextFormat::GREEN . "Equipped " . self::STYLES[$color]["name"] . " nameplate for " . $target->getName() . "!");
                $target->sendMessage(TextFormat::GREEN . "An admin equipped you with the " . self::STYLES[$color]["name"] . " nameplate!");
                return true;

            case "preview":
                if (!$sender instanceof Player) {
                    $sender->sendMessage(TextFormat::RED . "This command can only be used in-game.");
                    return true;
                }
                $savedColor = $this->data->get(strtolower($sender->getName()), "blue");
                $g = self::STYLES[$savedColor] ?? self::STYLES["blue"];

                $nametag = $g["top"] . "\n" .
                           $g["left"] . " " . TextFormat::GREEN . TextFormat::BOLD . $sender->getName() . " " . $g["right"];

                $sender->sendActionBarMessage($nametag);
                $sender->sendMessage(TextFormat::GOLD . "Previewing nameplate (" . $savedColor . ") on your Action Bar!");
                return true;

            case "remove":
                if (!$sender->hasPermission("nameplate.admin")) {
                    $sender->sendMessage(TextFormat::RED . "You do not have permission to use this command.");
                    return true;
                }
                if (count($args) < 2) {
                    $sender->sendMessage(TextFormat::YELLOW . "Usage: /nameplate remove <player>");
                    return true;
                }
                $target = $this->getServer()->getPlayerExact($args[1]);
                $targetName = $target !== null ? $target->getName() : $args[1];

                $this->data->remove(strtolower($targetName));
                $this->data->save();

                if ($target !== null) {
                    $target->setNameTag($target->getName());
                    $target->sendMessage(TextFormat::YELLOW . "Your custom nameplate was removed.");
                }

                $sender->sendMessage(TextFormat::GREEN . "Removed custom nameplate for " . $targetName . ".");
                return true;

            case "equip":
                if (!$sender instanceof Player) {
                    $sender->sendMessage(TextFormat::RED . "This command can only be used in-game.");
                    return true;
                }
                if (!$sender->hasPermission("nameplate.use")) {
                    $sender->sendMessage(TextFormat::RED . "You do not have permission to equip custom nameplates.");
                    return true;
                }
                if (count($args) < 2) {
                    $sender->sendMessage(TextFormat::YELLOW . "Usage: /nameplate equip <red|blue|pink|yellow>");
                    return true;
                }
                $color = strtolower($args[1]);
                if (!isset(self::STYLES[$color])) {
                    $sender->sendMessage(TextFormat::RED . "Invalid style! Options: red, blue, pink, yellow.");
                    return true;
                }

                $this->data->set(strtolower($sender->getName()), $color);
                $this->data->save();
                $this->updatePlayerNameplate($sender);

                $sender->sendMessage(TextFormat::GREEN . "Successfully equipped " . self::STYLES[$color]["name"] . " nameplate!");
                return true;

            case "list":
                $sender->sendMessage(TextFormat::GOLD . "--- Available Nameplates ---");
                foreach (self::STYLES as $key => $info) {
                    $sender->sendMessage(TextFormat::GREEN . "- " . TextFormat::WHITE . $key . TextFormat::GRAY . " (" . $info["name"] . ")");
                }
                return true;

            default:
                $sender->sendMessage(TextFormat::GOLD . "--- Custom Nameplate Commands ---");
                $sender->sendMessage(TextFormat::GREEN . "/nameplate preview" . TextFormat::GRAY . " - Preview nameplate on your action bar");
                $sender->sendMessage(TextFormat::GREEN . "/nameplate equip <color>" . TextFormat::GRAY . " - Equip a custom nameplate for yourself");
                $sender->sendMessage(TextFormat::GREEN . "/nameplate list" . TextFormat::GRAY . " - List available styles");
                if ($sender->hasPermission("nameplate.admin")) {
                    $sender->sendMessage(TextFormat::GREEN . "/nameplate set <player> <color>" . TextFormat::GRAY . " - Assign a nameplate to a player");
                    $sender->sendMessage(TextFormat::GREEN . "/nameplate remove <player>" . TextFormat::GRAY . " - Remove a player's nameplate");
                }
                return true;
        }
    }

    public function updatePlayerNameplate(Player $player): void {
        $savedColor = $this->data->get(strtolower($player->getName()), null);
        if ($savedColor === null || !isset(self::STYLES[$savedColor])) {
            $player->setNameTag($player->getName());
            return;
        }

        $g = self::STYLES[$savedColor];
        // Line 1: Top Flower ornament
        // Line 2: Left frame + Player Name + Right frame
        $nametag = $g["top"] . "\n" .
                   $g["left"] . " " . TextFormat::GREEN . TextFormat::BOLD . $player->getName() . " " . $g["right"];

        $player->setNameTag($nametag);
    }
}
