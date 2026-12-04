<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\SkyblockCore\api\BankAPI;
use FrostNetwork\SkyblockCore\api\auction\AuctionAPI;
use FrostNetwork\SkyblockCore\api\ShopAPI;

class CacheHandler {

    public static function handle(string $target): array {
        if ($target === 'bank' || $target === 'all') {
            if (class_exists(BankAPI::class) && method_exists(BankAPI::class, 'init')) {
                BankAPI::init();
            }
        }
        if ($target === 'auction' || $target === 'all') {
            if (class_exists(AuctionAPI::class) && method_exists(AuctionAPI::class, 'init')) {
                AuctionAPI::init();
            }
        }
        if ($target === 'shop' || $target === 'all') {
            if (class_exists(ShopAPI::class) && method_exists(ShopAPI::class, 'init')) {
                ShopAPI::init();
            }
        }
        return ['ok' => true, 'data' => ['reloaded' => $target]];
    }
}
