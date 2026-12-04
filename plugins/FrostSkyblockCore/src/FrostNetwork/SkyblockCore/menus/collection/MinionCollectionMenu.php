<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\menus\collection;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\collection\MinionCollection;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class MinionCollectionMenu extends GUI
{
    private int $page;
    private int $perPage = 28;

    public function __construct(
        private array $collections,
        private FrostPlayer $player,
        int $page = 1
    ) {
        $this->page = $page;
        parent::__construct($player, 'DoubleChest', 'Collection §7(Page '.$page.')');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $this->render($inv, $frostPlayer);
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();
        $inv = $this->getInventory();

        if (53 === $slot) {
            ++$this->page;
            $this->render($inv, $frostPlayer);

            return $transaction->discard();
        }

        if (45 === $slot) {
            --$this->page;
            $this->render($inv, $frostPlayer);

            return $transaction->discard();
        }

        return $transaction->discard();
    }

    private function render(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $inv->clearAll();

        $borders = array_merge(
            range(0, 8),
            range(45, 53),
            range(9, 45, 9),
            range(17, 53, 9)
        );

        foreach ($borders as $slot) {
            $inv->setItem(
                $slot,
                VanillaBlocks::STAINED_GLASS_PANE()
                    ->setColor(DyeColor::GRAY())
                    ->asItem()
                    ->setCustomName(' ')
            );
        }

        $offset = ($this->page - 1) * $this->perPage;
        $pageItems = array_slice($this->collections, $offset, $this->perPage);
        $slots = $this->getContentSlots();

        foreach ($pageItems as $index => $collectionItem) {
            if (!isset($slots[$index])) {
                break;
            }

            if (!MinionCollection::isUnlocked((string) $collectionItem->getVanillaName(), $frostPlayer)) {
                $inv->setItem($slots[$index], $this->getNotUnlockedItem($collectionItem));

                continue;
            }

            $name = str_replace('1', '', $collectionItem->getVanillaName());
            $lore = [];

            for ($i = 1; $i <= 11; ++$i) {
                $lore[] = MinionCollection::isUnlocked($name.$i, $frostPlayer)
                    ? '§r§aLvl '.Utils::roman($i).': '
                    : '§r§cLvl '.Utils::roman($i).': ';
            }

            $item = clone $collectionItem;
            $item->setLore($lore);
            $inv->setItem($slots[$index], $item);
        }

        $maxPage = (int) ceil(count($this->collections) / $this->perPage);

        if ($this->page > 1) {
            $inv->setItem(45, VanillaItems::ARROW()->setCustomName('§r§e« Previous Page'));
        }

        if ($this->page < $maxPage) {
            $inv->setItem(53, VanillaItems::ARROW()->setCustomName('§r§eNext Page »'));
        }
    }

    /**
     * Slots usable for content (28 slots).
     */
    private function getContentSlots(): array
    {
        return [
            10, 11, 12, 13, 14, 15, 16,
            19, 20, 21, 22, 23, 24, 25,
            28, 29, 30, 31, 32, 33, 34,
            37, 38, 39, 40, 41, 42, 43,
        ];
    }

    private function getNotUnlockedItem(Item $collection): Item
    {
        $item = API::getItem(CustomItemIds::LOCK);
        $item->setCustomName('§r§c'.$collection->getName());
        $item->setLore([
            '§r§7You have not crafted this minion yet.',
        ]);

        return $item;
    }
}
