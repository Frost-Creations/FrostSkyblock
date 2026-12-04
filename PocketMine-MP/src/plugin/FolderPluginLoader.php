<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 *
 *
 */

declare(strict_types=1);

namespace pocketmine\plugin;

use pocketmine\thread\ThreadSafeClassLoader;
use function class_exists;
use function dirname;
use function file_exists;
use function file_get_contents;
use function is_dir;
use function preg_match;

/**
 * Handles different types of plugins
 */
class FolderPluginLoader implements PluginLoader{
	public function __construct(
		private ThreadSafeClassLoader $loader
	){}

	public function canLoadPlugin(string $path) : bool {
		return is_dir($path) && file_exists($path . "/plugin.yml") && file_exists($path . "/src/");
	}

	public function loadPlugin(string $file) : void {
		$description = $this->getPluginDescription($file);
		if($description !== null) {
			$this->loader->addPath($description->getSrcNamespacePrefix(), "$file/src", true);
		}
		$vendorDir = $file . "/vendor";
		if(file_exists($vendorDir . "/composer/autoload_psr4.php")){
			$map = require $vendorDir . "/composer/autoload_psr4.php";
			if(is_array($map)){
				foreach($map as $namespace => $paths){
					$cleanNs = ltrim($namespace, '\\');
					if(
						str_starts_with($cleanNs, "pocketmine\\") ||
						str_starts_with($cleanNs, "raklib\\") ||
						str_starts_with($cleanNs, "pmmp\\") ||
						str_starts_with($cleanNs, "customiesdevs\\customies\\")
					){
						continue;
					}
					foreach((array) $paths as $path){
						$this->loader->addPath($namespace, $path);
					}
				}
			}
		}
		$autoloadPath = $vendorDir . "/autoload.php";
		if(file_exists($autoloadPath)){
			$autoloadReal = $vendorDir . "/composer/autoload_real.php";
			$shouldRequire = true;
			if(file_exists($autoloadReal)){
				$contentReal = file_get_contents($autoloadReal);
				if(preg_match('/class\s+(ComposerAutoloaderInit[a-zA-Z0-9_]+)/', $contentReal, $matches)){
					$className = $matches[1];
					if(class_exists($className, false)){
						$shouldRequire = false;
					}
				}
			}
			if($shouldRequire){
				$composerLoader = require $autoloadPath;
				if($composerLoader instanceof \Composer\Autoload\ClassLoader){
					$pluginNs = $description !== null ? $description->getSrcNamespacePrefix() : null;
					if($pluginNs !== null){
						$composerLoader->setPsr4(trim($pluginNs, '\\') . '\\', []);
					}
					$ignoredPrefixes = ["pocketmine", "raklib", "pmmp", "frostnetwork", "customiesdevs"];
					foreach($composerLoader->getPrefixesPsr4() as $prefix => $dirs){
						$cleanPrefix = strtolower(ltrim($prefix, '\\'));
						foreach($ignoredPrefixes as $ignored){
							if(str_starts_with($cleanPrefix, $ignored)){
								$composerLoader->setPsr4(trim($prefix, '\\') . '\\', []);
								break;
							}
						}
					}
					try {
						$refProperty = new \ReflectionProperty(\Composer\Autoload\ClassLoader::class, 'classMap');
						$refProperty->setAccessible(true);
						$classMap = $refProperty->getValue($composerLoader);
						if(is_array($classMap)){
							$filteredMap = [];
							foreach($classMap as $class => $path){
								$cleanClass = strtolower(ltrim($class, '\\'));
								$ignore = false;
								foreach($ignoredPrefixes as $ignored){
									if(str_starts_with($cleanClass, $ignored)){
										$ignore = true;
										break;
									}
								}
								if($ignore){
									continue;
								}
								if($pluginNs !== null && str_starts_with($cleanClass, strtolower($pluginNs))){
									continue;
								}
								$filteredMap[$class] = $path;
							}
							$refProperty->setValue($composerLoader, $filteredMap);
						}
					} catch (\Throwable) {}
				}
			}
		}
	}

	public function getPluginDescription(string $file) : ?PluginDescription {
		if(is_dir($file) && file_exists($file . "/plugin.yml")) {
			$yaml = @file_get_contents($file . "/plugin.yml");
			if($yaml !== "") {
				return new PluginDescription($yaml);
			}
		}
		return null;
	}

	public function getAccessProtocol() : string {
		return "";
	}
}
