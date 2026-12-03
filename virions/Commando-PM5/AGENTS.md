# AGENTS.md

## What this is

Commando — a PocketMine-MP command-framework **virion** (source-distributed plugin library), maintained by axolotl-plugin-orphanage. Target runtime is **axolotl-pm/PocketMine-MP API 5.36+**, not upstream pmmp. CI uses PHP 8.2. All code lives in `src/CortexPE/Commando/` (PSR-4 `CortexPE\Commando\`).

## Verify your changes

There is **no test suite**. The only verification is PHPStan static analysis (level 9):

```powershell
composer install
php vendor/bin/phpstan.phar analyze --no-progress
```

- `vendor/` and `composer.lock` are gitignored — always `composer install` first.
- The level-9 config lives in `phpstan.neon.dist` (the only config file) — PHPStan auto-resolves it when `phpstan.neon` is absent, so no copying is needed. It defines the `anyCallable`/`anyClosure` type aliases used throughout `src/`.

## Distribution

- Virion v3: metadata lives entirely in `composer.json` `extra.virion` (spec 3.0, namespace-root `CortexPE\Commando`) — keep it in sync when adding files under `src/`. No `.poggit.yml` / `virion.yml` (removed).
- Runtime dep: `muqsit/simple-packet-handler` (for API 4 support). Dev deps: `phpstan`, `pocketmine/pocketmine-mp`.

## Framework conventions (non-obvious)

- Extend `BaseCommand`, implement `prepare()` (register args/subcommands) and `onRun()`.
- `BaseCommand::__construct` signature is `(Plugin $plugin, string $name, Translatable|string $description = "", array $aliases = [])` — **`Plugin` is the first parameter**. Overriding constructors must preserve this; this differs from PocketMine's `PluginIdentifiableCommand` pattern.
- `BaseSubCommand` takes `(string $name, string $description = "", array $aliases = [])` — no `Plugin`.
- Register `PacketHooker::register($plugin)` on `onEnable()` or the client gets no argument listing (usage hints silently degrade).
- Arguments map to `onRun` `$args` by **name**, and are already type-converted (see `args/BaseArgument` subclasses).

## Reference

- `docs/MIGRATION.md` — 1.x → 2.x breaking changes (constructor signature, plugin-first registration).
- `README.md` — usage examples for the consuming plugin side.