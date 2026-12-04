<?php

declare(strict_types=1);

namespace dedou3d\NameplatePlugin;

use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;

class FlowerNameplateEntity extends Entity {

    public static function getNetworkTypeId(): string {
        return 'frost:flower_nameplate';
    }

    protected function getInitialSizeInfo(): EntitySizeInfo {
        return new EntitySizeInfo(0.8, 1.2);
    }

    protected function getInitialGravity(): float {
        return 0.0;
    }

    protected function getInitialDragMultiplier(): float {
        return 0.0;
    }

    public function setVariant(int $variant): void {
        $this->getNetworkProperties()->setInt(EntityMetadataProperties::VARIANT, $variant);
    }
}
