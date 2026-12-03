<?php
declare(strict_types=1);

namespace customiesdevs\customies\item\component;

final class FrameCountComponent implements ItemComponent {

	private int $count;

	public function __construct(int $count = 0) {
		$this->count = $count;
	}

	public function getName(): string {
		return "frame_count";
	}

	public function getValue(): int {
		return $this->count;
	}

	public function getPropertyMapping(): ?array {
		return ['frame_count' => $this->count];
	}
}
