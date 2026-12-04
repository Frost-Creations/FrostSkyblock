<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

use FrostNetwork\SkyblockCore\api\pet\Pet;
use FrostNetwork\SkyblockCore\api\pet\PetAPI;
use FrostNetwork\SkyblockCore\entitys\pet\PetEntity;
use FrostNetwork\SkyblockCore\entitys\pet\TeddyPetEntity;
use FrostNetwork\SkyblockCore\entitys\pet\VoidCatPetEntity;
use FrostNetwork\SkyblockCore\entitys\pet\YetiPetEntity;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Location;

trait PetSession
{
    /** @var array<string, Pet> */
    private array $pets = [];
    private ?string $activePetUuid = null;
    private ?PetEntity $activePetEntity = null;

    public function loadPets(): void
    {
        $rawPets = $this->getDatabase()->get("{$this->profileID}.{$this->frostPlayer}.pets");
        if (null !== $rawPets) {
            $data = json_decode($rawPets, true);
            if (is_array($data)) {
                foreach ($data as $petData) {
                    $pet = Pet::fromArray($petData);
                    if ($pet instanceof Pet) {
                        $this->pets[$pet->getUuid()] = $pet;
                        if ($pet->isActive()) {
                            $this->activePetUuid = $pet->getUuid();
                        }
                    }
                }
            }
        }
    }

    public function savePets(): void
    {
        $data = [];
        foreach ($this->pets as $pet) {
            $data[] = $pet->toArray();
        }
        $this->getDatabase()->set("{$this->profileID}.{$this->frostPlayer}.pets", json_encode($data));
    }

    /**
     * @return array<string, Pet>
     */
    public function getPets(): array
    {
        return $this->pets;
    }

    public function getPet(string $uuid): ?Pet
    {
        return $this->pets[$uuid] ?? null;
    }

    public function addPet(Pet $pet): void
    {
        $this->pets[$pet->getUuid()] = $pet;
        $this->savePets();
    }

    public function removePet(string $uuid): bool
    {
        if (isset($this->pets[$uuid])) {
            if ($this->activePetUuid === $uuid) {
                $this->despawnActivePet();
            }
            unset($this->pets[$uuid]);
            $this->savePets();
            return true;
        }
        return false;
    }

    public function getActivePet(): ?Pet
    {
        if (null === $this->activePetUuid) {
            return null;
        }
        return $this->pets[$this->activePetUuid] ?? null;
    }

    public function setActivePet(?string $uuid): void
    {
        $this->despawnActivePet();

        foreach ($this->pets as $pet) {
            $pet->setActive(false);
        }

        if (null !== $uuid && isset($this->pets[$uuid])) {
            $this->activePetUuid = $uuid;
            $this->pets[$uuid]->setActive(true);
            $this->spawnActivePet();
        } else {
            $this->activePetUuid = null;
        }

        $this->savePets();
    }

    public function spawnActivePet(): void
    {
        $this->despawnActivePet();

        $player = $this->getPlayer();
        $pet = $this->getActivePet();

        if (null === $player || !$player->isOnline() || null === $pet) {
            return;
        }

        $type = $pet->getType();
        if (null === $type) {
            return;
        }

        $loc = $player->getLocation();
        $spawnLoc = new Location($loc->x + 1, $loc->y + 0.5, $loc->z + 1, $loc->getWorld(), $loc->yaw, $loc->pitch);

        $entity = match (strtolower($type->getId())) {
            'yeti' => new YetiPetEntity($spawnLoc),
            'teddy' => new TeddyPetEntity($spawnLoc),
            'void_cat' => new VoidCatPetEntity($spawnLoc),
            default => new YetiPetEntity($spawnLoc),
        };

        $entity->setPetOwner($player, $pet);
        $entity->spawnToAll();

        $this->activePetEntity = $entity;
        Utils::playSound($player, 'random.orb', 1.0, 1.2);
    }

    public function despawnActivePet(): void
    {
        if (null !== $this->activePetEntity && !$this->activePetEntity->isClosed()) {
            $this->activePetEntity->flagForDespawn();
        }
        $this->activePetEntity = null;
    }

    public function getActivePetEntity(): ?PetEntity
    {
        return $this->activePetEntity;
    }

    public function getActivePetStatBonus(string $statKey): float
    {
        $pet = $this->getActivePet();
        if (null === $pet) {
            return 0.0;
        }

        $stats = $pet->getStats();
        return (float) ($stats[$statKey] ?? 0.0);
    }

    public function addExpToActivePet(float $exp): bool
    {
        $pet = $this->getActivePet();
        if (null === $pet) {
            return false;
        }

        $leveledUp = $pet->addExp($exp);
        $this->savePets();

        $player = $this->getPlayer();
        if ($leveledUp && null !== $player && $player->isOnline()) {
            $player->sendToasts(
                "§a§lPET LEVEL UP!",
                "§r§7Your §6" . $pet->getType()?->getName() . " §7reached §eLevel " . $pet->getLevel() . "!"
            );
            Utils::playSound($player, 'random.levelup', 1.0, 1.0);
            if (null !== $this->activePetEntity && !$this->activePetEntity->isClosed()) {
                $this->activePetEntity->updatePetNameTag($player);
            }
        }

        return $leveledUp;
    }
}
