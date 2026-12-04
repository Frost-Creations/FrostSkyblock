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

namespace FrostNetwork\SkyblockCore\api\rank;

class Rank
{
    private string $rankName;
    private string $nameFormat;
    private string $chatFormat;
    private array $perms;

    public function __construct(string $rankName, string $nameFormat, string $chatFormat, array $perms)
    {
        $this->rankName = $rankName;
        $this->nameFormat = $nameFormat;
        $this->chatFormat = $chatFormat;
        $this->perms = $perms;
    }

    public function getName(): string
    {
        return $this->rankName;
    }

    public function setName(string $value): void
    {
        $this->rankName = $value;
    }

    public function getNameFormat(): string
    {
        return $this->nameFormat;
    }

    public function setNameFormat(string $value): void
    {
        $this->nameFormat = $value;
    }

    public function getChatFormat(): string
    {
        return $this->chatFormat;
    }

    public function setChatFormat(string $value): void
    {
        $this->chatFormat = $value;
    }

    public function getPerms(): array
    {
        return $this->perms;
    }

    public function setPerms(array $value): void
    {
        $this->perms = $value;
    }
}
