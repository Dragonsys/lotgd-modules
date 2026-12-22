# Forest Special Race

`classic-lotgd/racefs.php` · **Category:** Shadowblack · **Version:** 1.1 · **Author:** shadowblack
**Requires:** None (home-city features need `cities`)
**Source:** Races__racefs.zip from dragonprime-reborn.ca

## Summary
A forest event ("a strange light") that can temporarily transform the player into a special race (default "Ice Lizard") for a number of days, with its own combat skill and aura buffs. It cannot be picked at race selection. It has a bug that can remove the Forest link from the capital (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The event turns the player into a temporary race (Ice Lizard), and the new day refuses that race. It sets `accounts.race` to a non-bundled race, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Forest event** (weight 100): the player sees a strange light (players already of this race just walk on).
  - **Get away:** roll 1–22 — usually nothing (7/22) or a dodged missile (4/22); 1/22 a 30-round strong aura, 1/22 a 60-round weak aura; 6/22 frozen: lose 1–5 turns and 10–50% of current HP; 1/22 a 50-round "Frost Curse" (−10% attack/defense, enemies +10%); 2/22 scared by a magic mushroom: −1 charm and a news item.
  - **Check it out:** roll 1–10 — 1: nothing; 2: 40-round strong aura; 3: 80-round weak aura; 4–10: if the player has been transformed fewer than `max` (2) times this DK and has `mindk` DKs, they become the race (old race and home city saved, home city set to `city`); otherwise +1 permanent max HP.
- **While transformed:**
  - Each new day the race "age" increases; at `days` (10) the player reverts to the old race and home city. Otherwise, uses of the racial skill reset to max(1, round(level/3)) and a permanent aura applies: level 5–9 `wname` (defense ×1.1, enemy defense ×0.9); level 10+ `grname` (also a minion hitting for level to 2×level).
  - **Racial skill** in the fight menu (`bname`, "Frost Breath"): 5 rounds, enemy attack and defense ×0.9, a minion hitting for level to level+DK damage; costs one use. Gaining a level divisible by 3 (above 4) at the master adds a use.
  - Stats panel shows Race and Age. Mine death chance `minedeathchance`% (15).
- **Dragon kill:** clears all transformation prefs and the per-DK counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of this race | Ice Lizard (coloured) |
| minedeathchance | Chance to die in the mine | 15 |
| days | Days until the player transforms back | 10 |
| city | Home city for this race | capital (game `villagename`) |
| max | Maximum transformations per DK | 2 |
| mindk | DKs required to be transformed | 0 |
| bname | Combat skill name | Frost Breath |
| wname | Weaker buff name | Aura of Frost |
| grname | Stronger buff name | Aura of Eternal Frost |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| age | Days since transformation | 0 |
| uses | Racial skill uses left | 1 |
| times | Transformations this DK | 0 |
| oldrace | Original race (view only) | |
| oldhome | Original home city (view only) | |

## Hooks
- Event hook `forest` (chance 100) — the strange light.
- `newday` — ageing, reverting, skill uses and aura.
- `dragonkill` — resets prefs.
- `fightnav-specialties`, `apply-specialties` — racial skill in combat.
- `training-victory` — extra skill use.
- `raceminedeath` — mine death chance.
- `charstats` — race and age.
- `village` — nav changes (see Notes).
- `changesetting` — follows a rename of the home village.

## Database & files
None. Uninstall moves players from `city` to the capital (with the default, a no-op) and resets the race to unknown.

## Notes
- **Capital forest bug:** the `village` hook blocks `forest.php` (and unblocks inn, stables, rock, HoF) whenever `cities` is active, `city` equals the capital and the player is in the capital — this applies to **every** player, not just transformed ones. With the default `city` (the capital) the Forest link disappears from the capital. Set `city` to another village to avoid it.
- The "frozen" outcome can push forest turns below zero.
- Uninstall resets transformed players to "unknown" race instead of their saved old race.
- The race name contains colour codes, which are also stored in `accounts.race`.
