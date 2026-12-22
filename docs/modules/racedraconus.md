# Race - Draconus

`classic-lotgd/racedraconus.php` · **Category:** Races · **Version:** 1.1 · **Author:** Lightbringer
**Requires:** racehuman 1.0
**Source:** Races__racedraconus.zip from dragonprime-reborn.ca

## Summary
A late-game, female-only dragon-folk race living in the Human village, adapted from a Succubus race. It has a defense bonus and gem finds, but a gold formula bug multiplies forest gold by 230. Do not enable without fixing it.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Install:** refuses unless `racehuman` is installed.
- **Race choice:** offered only to female characters with at least `mindk` dragon kills (default 50). The intro text still talks about "Succubi". With `cities`, home city and location become the Human village (capital if inactive).
- **Combat buff "Frightful Presence"** (each new day, permanent, PvP and training): defense +4+floor(level/4), enemies deal 15% more damage.
- **Forest:** `gemchance`% (5) to find a gem after a forest win below level 15. Creature gold is multiplied by (100 + `goldloss`) × 2 — 230× with the default 15 (see Notes).
- **PvP:** when attacked, +4+floor(level/4) defense but 30% less hitpoints.
- **Mine:** `minedeathchance`% (40), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 40 |
| gemchance | Percent chance to find a gem on forest victory | 5 |
| gemmessage | Gem message | Your Draconus senses tingle, and you notice a gem! |
| goldloss | Labelled "how much less gold"; used in a broken formula | 15 |
| mindk | Dragon kills needed | 50 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — female-only offer, home city.
- `newday` — defense buff, fixes home city.
- `battle-victory` — gem chance.
- `creatureencounter` — gold change, fixes home city.
- `pvpadjust` — PvP defense/HP changes.
- `raceminedeath` — mine death chance.
- `charstats` — shows the race.

## Database & files
None. Uninstall resets Draconus players to unknown race.

## Notes
- **Gold bug:** `$loss = (100 + goldloss) * 2` is used as the gold multiplier, so each forest creature drops about 230 times its normal gold. The intended formula was probably `(100 - goldloss) / 100`.
- Buff schema is misspelled `module-racedraconuus`.
- Not registered for `racenames`.
