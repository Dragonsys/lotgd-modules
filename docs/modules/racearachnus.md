# Race - Arachnus

`classic-lotgd/racearachnus.php` · **Category:** RPGSL · **Version:** 1.01 · **Author:** RPGSL
**Requires:** racespecialtyreptile 1.2
**Source:** Races__racearachnus.zip from dragonprime-reborn.ca

## Summary
A high-level spider-folk race with strong attack and defense bonuses and two extra PvP fights a day, paid for with half the player's charm and reduced forest gold. It has no village; Arachnai live in the reptile race's village.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racearachnus` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 25).
- **On choosing:** the player's charm is halved. With `cities`, home city becomes the `racespecialtyreptile` village (or the capital if that module is inactive); new characters are moved there.
- **Combat buff "Arachnai Venom"** (each new day, permanent, PvP and training): attack +2.75+floor(level/4), defense +1.75+floor(level/4), and `badguydmgmod` 1.25.
- **New day:** +2 player (PvP) fights.
- **Forest:** creature gold reduced by `goldloss`% (default 30).
- **PvP defense:** when attacked, +1+floor(level/4) defense but 5% less hitpoints.
- **Mine:** `minedeathchance`% (default 40) death chance, with a custom escape message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Arachnai to die in the mine | 40 |
| goldloss | Percent less gold found in forest fights | 30 |
| mindk | Dragon kills needed before the race is available | 25 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race offer; halves charm and sets home city.
- `newday` — racial buff and +2 PvP fights.
- `creatureencounter` — gold reduction; fixes home city.
- `pvpadjust` — defense up, hitpoints down when attacked.
- `raceminedeath` — mine death chance and save message.
- `charstats` — shows the race.
- `racenames` — registers "Arachnus".

## Database & files
None. Uninstall resets Arachnus players' race in `accounts`. Readme: `modules/racearachnus/readme.txt` (standard install steps only).

## Notes
- `badguydmgmod` 1.25 makes creatures deal 25% more damage to the player, which looks like an unintended penalty for a "venom" buff (`dmgmod` would boost the player).
- The settings title row is written `"Arachnus Race Settings, title"` with a space, so it may show as a plain text field instead of a header.
- Charm is halved every time the race is set (each dragon kill re-pick).
