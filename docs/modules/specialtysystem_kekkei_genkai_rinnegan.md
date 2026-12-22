# Specialty System - Rinnegan

`classic-lotgd/specialtysystem_kekkei_genkai_rinnegan.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** ShinobiIceSlayer, based on work by Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The Rinnegan bloodline (Pain's Six Paths) for the Shinobi Legends specialty system. Hidden and not selectable; players who earned it through `circulum_rinnegan` can summon path bodies as companions in combat and use each path's techniques.

## Resurrection compatibility
**Not planned for conversion.** It depends on `circulum_rinnegan`, and the Circulum Vitae rebirth system and its add-ons are left unconverted.

## What it does
- Registered as "Kekkei Genkai Rinnegan" with DK minimum -1 and `noaddskillpoints` (uses total chakra).
- Shown when the player has chakra left and `circulum_rinnegan`'s `stack` pref is above 0. Kokushintō (1 chakra, needs at least 2): 3 rounds, enemy attack and defence ×0.9.
- Each Rinnegan level unlocks one more path: 1 Deva, 2 Naraka, 3 Animal, 4 Preta, 5 Asura, 6 Human. Each path is first summoned as a companion (1 chakra, once per day, tracked in `circulum_rinnegan`'s `pathsused` pref); once it is present, its techniques appear. While the `deva_2` buff runs, all path skills are hidden.
  - **Deva** (companion: half max HP+20, half attack/defence): Bansho Ten'in (3, 3 rounds enemy defence ×0.7), Shinra Tensei attack (3, one hit of about DK+level, then 3-round recharge), Shinra Tensei defence (4, 3 rounds invulnerable), Grand Shinra Tensei (13, area hit DK×stack+1 to DK×stack+level, then 5-round recharge), Chibaku Tensei (15, 5 rounds, enemy cannot attack, area damage up to DK×stack).
  - **Naraka** (defend-only companion): Summon Outer Path (2, 10-round buff); with the Outer Path present, Heal a damaged path (3) or Revive a path summoned today that has died (5).
  - **Animal** (defend-only companion): Kuchiyose Attack (7, random attacking beast at 55% max HP, 75% attack), Kuchiyose Defence (7, random defending beast at 75% max HP/defence), Zōfuku Kuchiyose (14, multi-headed dog).
  - **Preta** (defend-only companion): Fūjutsu Kyūin (3, removes the enemy buff `jutsucreatures`), Chakura Kyūin (5, 3 rounds of 2×level to max(DK,16)+level damage).
  - **Asura** (fighting companion at 80% HP): Propulsion Boots (3), Kaiwan no Hiya (5), Missile Barrage (8, level/2 area hits), Laser Explosion (10, area hit of DK×stack ± level).
  - **Human**: summon only; no techniques in this module.
- A path skill used after its body has died fails with a message and costs nothing.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| deva_1_marker | Marker used to rebuild the fight nav when the deva_1 buff expires | – |
| deva_2_marker | Same for deva_2 | – |

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.
- `battle` – watches the `deva_1`/`deva_2` recharge buffs and clears the specialty system's fight-nav cache when they expire.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
- Uses the core's `specialtysystem` table.
- Helper files (shared with `circulum_rinnegan`, copied from Shinobi Legends): `modules/rinnegan/functions.php` (`check_paths()`, which reads the companions list) and `modules/rinnegan/paths/{deva,naraka,animal,preta,asura,human}_functions.php` (per-path nav and apply code). `modules/rinnegan/dohook/` and `modules/rinnegan/run/` belong to `circulum_rinnegan`.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core and `circulum_rinnegan` (stack and `pathsused` prefs), and on the 1.1.x companions system.
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_rinneganspecialtysystem_kekkei_genkai_rinnegan_uninstall`); on stock 1.1.x core uninstalling causes a fatal "undefined function" error.
- Bug: Zōfuku Kuchiyose creates a companion with 65× the player's max HP, 70× attack+10 and 60× defence+10 (`*65` instead of `*0.65` etc.), making it practically unkillable.
- In the `battle` hook the deva_2 branch resets `deva_1_marker` instead of `deva_2_marker`, so the cache is cleared on every later battle round.
- `get_preta_fightnavs()` reads `$session` without declaring it global, so the Fūjutsu label shows an empty name.
- Naraka heal/revive builds a file name and function name from the link's `healed` value (`require_once("modules/rinnegan/paths/...")` and `$fname()`); forced navigation keeps players to the offered links, but this is fragile code.
