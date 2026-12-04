<?php 

namespace FrostNetwork\SkyblockCore\menus\servers;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\communication\pmQuery\PMQuery;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class ServersMenu {

    public static function send(FrostPlayer $player): void
{
    $hubServers = CommunicationAPI::$hubServers;
    $currentServerName = API::getServerName();

    $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($hubServers) {
        if ($data === null || !isset($hubServers[$data])) {
            return;
        }

        $serverName = $hubServers[$data];
        $srv = CommunicationAPI::getServers($serverName);

        if ($srv === null) {
            MessageAPI::sendError($player, "server-offline");
            return;
        }

        $info = PMQuery::query($srv['ip'], $srv['port']);

        if (($info['Players'] ?? 0) < ($info['MaxPlayers'] ?? 0)) {
            Utils::transfer($player, $serverName);
            return;
        }

        MessageAPI::sendError($player, "server-full");
    });

    $form->setTitle("§l§o§n§g§rSelect Server");

    foreach ($hubServers as $serverName) {
        $srv = CommunicationAPI::getServers($serverName);

        if ($srv === null) {
            $form->addButton("§c$serverName\n§cOffline");
            continue;
        }

        $info = PMQuery::query($srv['ip'], $srv['port']);

        $onlinePlayers = $info['Players'] ?? 0;
        $maxPlayers    = $info['MaxPlayers'] ?? 0;

        $lore = ($serverName === $currentServerName)
            ? "§aCurrent Server"
            : "§e{$onlinePlayers}/{$maxPlayers}";

        $form->addButton("§f{$serverName}\n{$lore}");
    }

    $player->sendForm($form);
}
}