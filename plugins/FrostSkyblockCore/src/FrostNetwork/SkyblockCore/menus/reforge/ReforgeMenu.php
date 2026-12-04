<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\menus\reforge;

use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\reforge\ReforgeAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;

final class ReforgeMenu
{
    public static function menu(FrostPlayer $player): void
    {
        $items = [];

        foreach ($player->getInventory()->getContents() as $item) {
            if (($item instanceof FrostItem || $item instanceof FrostArmor) && $item->isReforgeable()) {
                $items[] = $item;
            }
        }

        if ([] === $items) {
            $player->sendMessage('§cNo reforgable items.');

            return;
        }

        $form = new FrostSimpleForm(
            function (FrostPlayer $player, ?int $data) use ($items): void {
                if (null === $data || !isset($items[$data])) {
                    return;
                }
                self::confirmReforge($player, $items[$data]);
            }
        );

        $form->setTitle('§l§o§n§g§rReforge');

        foreach ($items as $item) {
            $form->addButton($item->getName());
        }

        $player->sendForm($form);
    }

    public static function confirmReforge(FrostPlayer $player, FrostItem $item): void
    {
        $cost = ReforgeAPI::getCost($item);
        $form = new FrostSimpleForm(
            function (FrostPlayer $player, ?int $data) use ($item, $cost): void {
                if (0 !== $data) {
                    return;
                }

                $reforge = ReforgeAPI::getRandomReforge($item);
                if (null === $reforge) {
                    $player->sendMessage('§cNo reforges available.');

                    return;
                }

                if ($cost > EconomyAPI::getMoney($player)) {
                    $player->sendMessage('not incacient money');

                    return;
                }

                $inv = $player->getInventory();
                $inv->removeItem($item);

                EconomyAPI::removeMoney($player, $cost, 'Reforge');
                ReforgeAPI::addReforge($item, $reforge);

                $inv->addItem($item);

                $player->sendMessage("§aReforged: §e{$item->getItemName()} To ".$item->getName());
            }
        );

        $form->setTitle('§l§o§n§g§rConfirm');
        $form->setContent("Reforge {$item->getName()} for §6{$cost} coins?");
        $form->addButton('§aConfirm');
        $form->addButton('§cCancel');

        $player->sendForm($form);
    }
}
