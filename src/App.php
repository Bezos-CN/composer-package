<?php

namespace Pakto\Octane;

class App
{
	public static function getVersion()
	{
		$composerJson = dirname(__DIR__).'/composer.json';
		if (!file_exists($composerJson)) {
			return "0.0.0";
		}


		$data = json_decode(file_get_contents($composerJson), true);
		return $data['version'] ?? '0.0.0';
	}
}