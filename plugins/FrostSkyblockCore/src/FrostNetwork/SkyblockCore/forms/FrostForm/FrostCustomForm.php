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

namespace FrostNetwork\SkyblockCore\forms\FrostForm;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\player\Player;

class FrostCustomForm implements \JsonSerializable, FrostForm
{
    private string $title = '';
    private array $elements = [];
    private $callback;

    public function __construct(callable $callback)
    {
        $this->callback = $callback;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function addInput(string $text, string $placeholder = '', string $default = ''): self
    {
        $this->elements[] = ['type' => 'input', 'text' => $text, 'placeholder' => $placeholder, 'default' => $default];

        return $this;
    }

    public function addLabel(string $text): self
    {
        $this->elements[] = ['type' => 'label', 'text' => $text];

        return $this;
    }

    public function addHeader(string $text): self
    {
        $this->elements[] = ['type' => 'header', 'text' => $text];

        return $this;
    }

    public function addDivider(): self
    {
        $this->elements[] = ['type' => 'divider', 'text' => ''];

        return $this;
    }

    public function addDropdown(string $text, array $options, int $default = 0): self
    {
        $this->elements[] = ['type' => 'dropdown', 'text' => $text, 'options' => $options, 'default' => $default];

        return $this;
    }

    public function addToggle(string $text, bool $default = false): self
    {
        $this->elements[] = ['type' => 'toggle', 'text' => $text, 'default' => $default];

        return $this;
    }

    public function addSlider(string $text, float $min, float $max, float $step = 1.0, float $default = 0.0): self
    {
        $this->elements[] = ['type' => 'slider', 'text' => $text, 'min' => $min, 'max' => $max, 'step' => $step, 'default' => $default];

        return $this;
    }

    /**
     * @param FrostPlayer $player
     * @param mixed       $data
     */
    public function handleResponse(FrostPlayer|Player $player, $data): void
    {
        ($this->callback)($player, is_array($data) ? $data : null);
    }

    public function jsonSerialize(): array
    {
        return [
            'type' => 'custom_form',
            'title' => $this->title,
            'content' => $this->elements,
        ];
    }
}
