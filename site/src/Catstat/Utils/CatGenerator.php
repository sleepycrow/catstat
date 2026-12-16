<?php
namespace Catstat\Utils;

use Catstat\Utils\Sprite;

class CatGenerator {
	private static array $RANDOM_SPRITE_COUNT = [
		'body' => 15,
		'fur' => 10,
		'eyes' => 15,
		'mouth' => 10,
		'accessory' => 16,
	];

	private static array $DEFAULT_PRIORITIES = [
		'body' => 0,
		'fur' => 1,
		'eyes' => 2,
		'mouth' => 3,
		'accessory' => 4,
	];
	
	private static array $KEYWORD_LAYERS = [
		//'Example' => [ 'accessory_example', 99 ],
		'gravellands' => [ 's_bg_gravellands', -10 ],
		'piss' => [ 's_bg_piss', -10 ],
		'polish' => [ 's_bg_zabka', -10 ],
		'courtroom' => [ 's_bg_courtroom', -10 ],
		'expie' => [ 's_fg_expie', 10 ],
		'banban' => [ 's_fg_banban', 10 ],
		'agafeet' => [ 's_accessory_agafeet', 11 ],
		'teddy' => [ 's_fg_teddy', 10 ],
		'orion' => [ 's_fg_orion', 10 ],
		'sahur' => [ 's_fg_sahur', 10 ],
	];
	
	private static array $SPRITE_RULES = [
		/*
		'accessory_example' => [
			'layer_conflicts' => [ 'body', 'fur' ],
			'sprite_conflicts' => [ 'accessory_1', 'accessory_2' ],
		],
		*/
		's_fg_expie' => [ 'layer_conflicts' => [ 'body', 'fur', 'eyes', 'mouth' ] ],
		's_fg_banban' => [ 'layer_conflicts' => [ 'body', 'fur', 'eyes', 'mouth' ] ],
		's_fg_teddy' => [ 'layer_conflicts' => [ 'body', 'fur', 'eyes', 'mouth' ] ],
		's_fg_orion' => [ 'layer_conflicts' => [ 'body', 'fur', 'eyes', 'mouth' ] ],
		's_fg_sahur' => [ 'layer_conflicts' => [ 'body', 'fur', 'eyes', 'mouth' ] ],
	];

	public static function generate(string $cat_name): array {
		// Gather layers
		$basic_layers = ['body', 'fur', 'eyes', 'mouth'];
		$cat_name = trim(strtolower($cat_name));
		$accessory_layers = array_diff(explode(' ', $cat_name), ['kitty']);
		$layers = array_merge($basic_layers, $accessory_layers);

		// Seed the random number generator
		$seed = hexdec(substr(md5($cat_name), 0, count($layers)));
		srand(intval($seed));

		// Gather sprites
		$basic_sprites = array_map([CatGenerator::class, 'get_basic_sprite'], $basic_layers);
		$accessory_sprites = array_map([CatGenerator::class, 'get_accessory_sprite'], $accessory_layers);
		$sprites = array_merge($basic_sprites, $accessory_sprites);

		// Enforce sprite order
		$mappings = array_combine($layers, $sprites);
		uasort($mappings, [CatGenerator::class, 'compare_sprites']);

		// Enforce sprite rules
		for ($i = count($layers) - 1; $i >= 0; $i--) {
			$layer = $layers[$i];

			if (!array_key_exists($layer, $mappings)) continue; // in case we delete a layer before we get to it
			$sprite = $mappings[$layer];

			if (!array_key_exists($sprite->name, CatGenerator::$SPRITE_RULES)) continue;
			$rules = CatGenerator::$SPRITE_RULES[$sprite->name];

			if (array_key_exists('layer_conflicts', $rules))
				CatGenerator::remove_conflicting_layers($rules['layer_conflicts'], $mappings);

			if (array_key_exists('sprite_conflicts', $rules))
				CatGenerator::remove_conflicting_sprites($rules['sprite_conflicts'], $mappings);
		}

		// Assemble sprite stack
		$final_sprites = $mappings;
		$final_sprites = array_values($final_sprites);
		$final_sprites = array_map(fn(Sprite $sprite): string => $sprite->get_path(), $final_sprites);
		return array_unique($final_sprites);
	}

	public static function get_basic_sprite(string $layer, ?int $priority = null): Sprite {
		$max = CatGenerator::$RANDOM_SPRITE_COUNT[$layer];
		$name = $layer . '_' . rand(1, $max);
		$priority = $priority !== null ? $priority : CatGenerator::$DEFAULT_PRIORITIES[$layer];
		return new Sprite($name, $priority);
	}

	public static function get_accessory_sprite(string $layer): Sprite {
		if (!array_key_exists($layer, CatGenerator::$KEYWORD_LAYERS))
			return CatGenerator::get_basic_sprite('accessory');

		$args = CatGenerator::$KEYWORD_LAYERS[$layer];
		return new Sprite(...$args);
	}

	public static function compare_sprites(Sprite $a, Sprite $b): int {
		return $a->priority - $b->priority;
	}

	private static function remove_conflicting_layers(array $layers, array &$mapping): void {
		foreach ($layers as $layer) {
			if (array_key_exists($layer, $mapping)) unset($mapping[$layer]);
		}
	}

	private static function remove_conflicting_sprites(array $conflict_sprites, array &$mapping): void {
		$layers = array_keys($mapping);
		foreach ($layers as $layer) {
			$sprite = $mapping[$layer];
			if (in_array($sprite->name, $conflict_sprites)) unset($mapping[$layer]);
		}
	}
}
