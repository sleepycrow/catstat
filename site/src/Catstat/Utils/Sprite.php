<?php
namespace Catstat\Utils;

class Sprite {
	public final string $name;
	public final int $priority;

	public function __construct(string $name, int $priority = 0) {
		$this->name = $name;
		$this->priority = $priority;
	}

	public function get_path(): string {
		return '/sprites/' . $this->name . '.png';
	}
}
