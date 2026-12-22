# The Vampire

`classic-lotgd/ethvampire.php` · **Category:** Village Specials · **Version:** 1.2 · **Author:** Eth
**Requires:** alignment
**Source:** ethvampire.zip from dragonprime-reborn.ca

## Summary
A random event in which a vampire bites the player once per dragon kill. Most victims just lose half their turns and HP; one in three is turned evil (alignment set to 0) and, if the `racevamp` module is active, turned into a Vampire.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The bite itself works, but turning victims into the Vampire race is impossible. The module sets the race `Vampire` (`ethvampire.php:119,180`) only when `racevamp` is active, and the core rejects any non-bundled race with "Invalid bundled identity" (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source).

## What it does
- Happens in the village or the forest depending on `where` (chosen at install time), with chance `villagechance` / `forestchance` (default 10), and only if the player has not been bitten since their last dragon kill.
- The player is attacked and clicks "Wake Up". Then:
  - 2 in 3: found by villagers / a hunter; forest fights and current HP are halved.
  - 1 in 3: changed by the bite. With `racevamp` active and enough DKs (its `mindk`), a non-vampire becomes race "Vampire" with the "Vampiric Elders" racial buff (attack bonus based on favour / `racevamp` `favorratio`, minimum 3). Existing vampires and everyone else just get the "evil" text. In all these cases alignment is set to 0 (`set_align`).
- Dragon kill resets `beenbitten`.

## Settings
| Setting | Description | Default |
|---|---|---|
| where | Where does this event occur? (Village / Forest) | 0 (Village) |
| vamploc | What town should it appear in? | capital village name |
| villagechance | Chance of being bitten in village (0–100) | 10 |
| forestchance | Chance of being bitten in forest (0–100) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| beenbitten | Been bitten yet? | 0 |

## Hooks
- `dragonkill` – resets `beenbitten`.
- `changesetting` – follows village renames for `vamploc`.
- `newday` – registered but does nothing.
- Event hook `village` or `forest` (depending on `where` at install) – the attack.

## Database & files
None. Includes `modules/alignment/func.php` at file load.

## Notes
- `where` is only read in install; changing it later has no effect until the module is reinstalled.
- `vamploc` is never used; the village event fires in every village.
- `switch` cases use bare words `case village:` / `case forest:` (undefined constants): warnings on PHP 7, a fatal error on PHP 8.
- The top-level `require_once("./modules/alignment/func.php")` is a fatal error if the alignment module files are missing.
