<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\api\webhook;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\webhook\Webhook;
use libasynCurl\Curl;
use pocketmine\utils\InternetRequestResult;

class WebhookAPI extends BaseAPI {

    public static function sendWebhook(Webhook $webhook, string $url = "https://discord.com/api/webhooks/1408450990931312700/2mpMRea4NyYj1U4vmARSK8oX-k79hkSL8fg65uWcIIJWB48MqSIzj_Z7budDvV_N3BzX"): void
    {
      $payload = json_encode($webhook, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
      Curl::postRequest(
    $url,
    $payload,
    10,
    [
        "Content-Type: application/json",
        "Content-Length: " . strlen($payload)
    ],
    function (?InternetRequestResult $result): void {
        if ($result === null) {
            self::getSource()::getInstance()->getLogger()->error("Webhook failed: No result returned");
            return;
        }

        if ($result->getCode() < 200 || $result->getCode() >= 300) {
            self::getSource()::getInstance()->getLogger()->error(
                "Webhook HTTP {$result->getCode()}: " . $result->getBody()
            );
        }
    }
);

    }
}