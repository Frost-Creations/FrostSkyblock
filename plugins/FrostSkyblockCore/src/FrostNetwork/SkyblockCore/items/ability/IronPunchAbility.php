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

namespace FrostNetwork\SkyblockCore\items\ability;

use FrostNetwork\SkyblockCore\entitys\objects\HealthEntity;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\entity\Location;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\world\particle\BlockBreakParticle;
use pocketmine\world\particle\DustParticle;

class IronPunchAbility extends ItemAbility
{
    public function __construct()
    {
        parent::__construct('§eIron Punch', 70, 3);
    }

    protected function execute(FrostPlayer $player, Item $item): bool
    {
        $world = $player->getWorld();
        $pos = $player->getPosition();

        Utils::playSoundNearby($pos, $world, 'random.anvil_land', 1.0, 1.2);
        Utils::playSoundNearby($pos, $world, 'random.explode', 0.8, 1.5);

        $radius = 4.5;
        $ironBlock = VanillaBlocks::IRON();

        // 1. Calculate 6 vertices of the regular hexagon (4.5-block radius)
        $vertices = [];
        for ($i = 0; $i < 6; ++$i) {
            $angle = deg2rad($i * 60.0);
            $vertices[] = new Vector3(
                $pos->x + $radius * cos($angle),
                $pos->y + 0.1,
                $pos->z + $radius * sin($angle)
            );
        }

        // 2. Spawn 6 falling iron block entities at the vertices from above (auto-despawn on land)
        foreach ($vertices as $vertex) {
            $spawnLocation = Location::fromObject($vertex->add(0, 3.5, 0), $world);
            $fallingBlock = new GolemFallingBlock($spawnLocation, $ironBlock);
            $fallingBlock->spawnToAll();
        }

        // 3. Draw hexagon perimeter & ground particle pattern
        $ironColor = new Color(220, 220, 225);
        $dustParticle = new DustParticle($ironColor);
        $centerPos = new Vector3($pos->x, $pos->y + 0.1, $pos->z);

        // Spokes from player center to 6 vertices
        $spokeSteps = 12;
        foreach ($vertices as $vertex) {
            for ($step = 1; $step <= $spokeSteps; ++$step) {
                $t = $step / $spokeSteps;
                $x = $centerPos->x + $t * ($vertex->x - $centerPos->x);
                $z = $centerPos->z + $t * ($vertex->z - $centerPos->z);

                $particlePos = new Vector3($x, $pos->y + 0.1, $z);
                $world->addParticle($particlePos, $dustParticle);
            }
        }

        // Hexagon outer 6 perimeter edges
        $stepsPerEdge = 14;
        for ($i = 0; $i < 6; ++$i) {
            $v1 = $vertices[$i];
            $v2 = $vertices[($i + 1) % 6];

            for ($step = 0; $step <= $stepsPerEdge; ++$step) {
                $t = $step / $stepsPerEdge;
                $x = $v1->x + $t * ($v2->x - $v1->x);
                $z = $v1->z + $t * ($v2->z - $v1->z);

                $particlePos = new Vector3($x, $pos->y + 0.1, $z);
                $world->addParticle($particlePos, $dustParticle);
                $world->addParticle($particlePos->add(0, 0.4, 0), $dustParticle);
            }
        }

        // Impact particles at center
        $world->addParticle($centerPos->add(0, 0.5, 0), new BlockBreakParticle($ironBlock));

        // 4. Hitbox check (4.5 radius), Magic Damage, and Pull Inward
        $bb = $player->getBoundingBox()->expandedCopy(4.5, 3.0, 4.5);
        foreach ($world->getNearbyEntities($bb, $player) as $entity) {
            if ($entity instanceof Mob && !$entity instanceof HealthEntity && $entity->isAlive()) {
                if ($player->getPosition()->distance($entity->getPosition()) <= 4.8) {
                    $event = new playerAttackEntity($player, $entity, 250);
                    $event->setIsMagicDamage(true);
                    $event->setKnockback(-0.4);
                    $event->setCause($this);
                    $event->call();

                    // Pull entity inward toward player
                    $dx = $player->getPosition()->x - $entity->getPosition()->x;
                    $dz = $player->getPosition()->z - $entity->getPosition()->z;
                    $dist = sqrt($dx * $dx + $dz * $dz);
                    if ($dist > 0.1) {
                        $pullX = ($dx / $dist) * 0.45;
                        $pullZ = ($dz / $dist) * 0.45;
                        $entity->setMotion(new Vector3($pullX, 0.25, $pullZ));
                    }
                }
            }
        }

        return true;
    }
}
