# Circulum Vitae - Rinnegan

`classic-lotgd/circulum_rinnegan.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** ShinobiIceSlaeyer, based on work by Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: the Rinnegan and the Six Paths of Pain. It gives a permanent combat buff, lets the player switch chakra specialty at will, and adds a "Human Path" spy ability in the dwellings. The Paths themselves are fought with through a separate specialty module.

## Resurrection compatibility
**Not planned for conversion.** The Rinnegan benefit comes with the Circulum Vitae rebirth system, none of which is being converted.

## What it does
- **Circulum hidden cave**: "Rinnegan" in category "Sage Arts". Choosing it raises `stack` by 1; each pick unlocks another Path.
- **New day** (when active): resets the daily list of summoned Paths, removes any Path companions left over, and applies the permanent "Rinnegan" buff, which scales enemy attack and defence by `0.95 / sqrt(stack)` (so stronger with each pick).
- **Training grounds** ("Go to Nagato"):
  - **Idle Chitchat** – random line.
  - **Master Chakra → Learn Another** – lists every specialtysystem chakra specialty except the current one and `specialtysystem_basic`; picking one makes it the active specialty (sets the player's specialty to `SS`).
- **Dwellings**: if the Human Path companion is currently summoned, a "Get Information" nav appears. For 2 chakra uses the player sees a list of everyone sleeping in dwellings at the current location, with dwelling name and owner.
- **Bio**: "Born as the Sage of One Path … Six Paths".

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| pathsused | Paths summoned today (serialized, view only) | (empty) |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line.
- `traininggrounds` – Nagato nav.
- `newday` – resets paths, strips Path companions, applies the Rinnegan buff (`modules/rinnegan/dohook/newday.php`).
- `dwellings` – Human Path "Get Information" nav.

## Database & files
- Helper folder `modules/rinnegan/` (copied from Shinobi Legends): `functions.php` (`check_paths()` reads the global `$companions`), `dohook/newday.php`, `run/case_*.php` (one file per op), and `paths/*_functions.php`, which hold the six Path summon/fight code used by `specialtysystem_kekkei_genkai_rinnegan`.
- `case_steal.php` reads `module_userprefs`, `accounts` and the `dwellings` table.

## Notes
- Requires `specialtysystem` (and its Rinnegan specialty module) and `dwellings`; neither is declared in `requires`.
- The run function includes `modules/rinnegan/run/case_$op.php` directly from the `op` value. Under normal forced navigation `op` can only be an offered value; it would be a file-inclusion risk only if forced navigation were bypassed.
- "Steal his knowledge" only checks chakra when drawing the nav, not when spending it.
- `case_change.php` prints the specialty links with an unclosed `href='…` quote, so the in-text links are broken (the navs still work).
- The exclusivity with `circulum_sage` and `maxstack` are not enforced (entry always `active`).
