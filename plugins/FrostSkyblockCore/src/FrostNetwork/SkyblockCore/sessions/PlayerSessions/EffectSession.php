<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
 *  Copyright (c) 2026-2027 FrostNetwork
 *  Created by FrostTeam.
 *
 *  This file is part of FrostCoreV2 and is protected by copyright law.
 *  Unauthorized reproduction, distribution, or modification of this file
 *  or any part of FrostNetwork software is strictly prohibited and may result
 *  in severe civil and criminal penalties.
 *
 *  By using this software, you agree to the terms and conditions outlined in the EULA.
 *  If you do not agree to these terms, you must not use this software.
 */

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\sessions\PlayerSessions;

use pocketmine\data\bedrock\EffectIdMap;
use pocketmine\entity\effect\EffectInstance;

trait EffectSession
{
    /**
     * @throws \JsonException
     */
    public function saveEffects(): void
    {
        $effects = $this->player->getEffects()->all();
        if (empty($effects)) {
            return;
        }
        $effectsData = [];
        foreach ($effects as $effect) {
            $effectsData[] = [
                'id' => EffectIdMap::getInstance()->toId($effect->getType()),
                'duration' => $effect->getDuration(),
                'amplifier' => $effect->getAmplifier(),
                'visible' => $effect->isVisible(),
                'ambient' => $effect->isAmbient(),
            ];
        }
        $this->getDatabase()->set("{$this->frostPlayer}.{$this->profileID}.effects", json_encode($effectsData));
    }

    /**
     * @throws \JsonException
     */
    public function getProfileEffects(): array
    {
        $effectsData = json_decode($this->getDatabase()->get("{$this->frostPlayer}.{$this->profileID}.effects") ?? '[]', true);

        if (empty($effectsData)) {
            return [];
        }

        $effects = [];
        foreach ($effectsData as $data) {
            $effectType = EffectIdMap::getInstance()->fromId($data['id']);

            if (null === $effectType) {
                continue;
            }

            $effect = new EffectInstance($effectType, $data['duration'], $data['amplifier'], $data['visible'], $data['ambient']);
            $effects[] = $effect;
        }

        return $effects;
    }
}
