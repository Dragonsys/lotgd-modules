# Race - Gefallener Engel (Fallen Angel)

`classic-lotgd/racefallenangel.php` · **Category:** Races · **Version:** 1.10 · **Author:** Arvex
**Requires:** racevamp 1.1, alignment 1.6
**Source:** Races__racefallenangel.zip from dragonprime-reborn.ca

## Summary
A German high-level donator race, "Fallen Angel", living in the Vampire village. It gets a strong attack and defense buff and extra experience, with an alignment-based daily HP bonus or penalty, and a harsh death rule wipes its favor. Player text is German.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racefallenangel` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (25) and at least `cost` unspent donation points (1000). The points are checked but not spent. Home city is the `racevamp` village (capital if inactive); new characters (age 0) are moved there.
- **New day:**
  - Permanent buff "Engelhafte Sinne" (PvP and training): defense +1+floor(level/5), attack +1+floor(level/3).
  - Below level 15, `gemchance`% (2) to receive a gem.
  - If alignment is above `align` (67): +`randhp`% (22.5) of max HP for the day; otherwise the same amount is **subtracted** as divine punishment.
- **Forest encounters:** creature experience +`creaturexp`% (5) and gold −`goldloss`% (10).
- **After any battle victory:** if HP is below 75% of max, heals `hpheal`% (5) of max HP.
- **On any battle defeat:** the player is marked dead and loses all grave fights, soul points and favor (`deathpower` = 0), so they cannot fight in the graveyard and must wait for the next day.
- **PvP:** when attacked, +1+floor(level/5) defense and +1+floor(level/3) attack, but `creaturehp`% (5) fewer hitpoints.
- **Mine:** `minedeathchance`% (55), with a save message.
- **Lodge:** lists the DK and donation requirement.
- Stats panel shows "Rasse" under a "Dein Profil" heading.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed to choose the race | 25 |
| cost | Donation points needed (not spent) | 1000 |
| minedeathchance | Chance to die in the mine | 55 |
| goldloss | Percent less gold (5–25) | 10 |
| creaturexp | Percent more experience (1–10) | 5 |
| gemchance | Chance of a gem per new day (0–10) | 2 |
| gemmessage | Gem message | (German) |
| creaturehp | Percent fewer hitpoints when attacked in PvP (1–9) | 5 |
| randhp | Percent of max HP added/removed on new day | 22.5 |
| align | Alignment needed for the HP bonus | 67 |
| hpheal | Percent healed after a fight when HP ≤ 75% (0–10) | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — buff, gem chance, alignment HP bonus/penalty.
- `creatureencounter` — experience and gold.
- `battle-victory` — post-fight heal.
- `battle-defeat` — death penalty.
- `pvpadjust` — PvP adjustments.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames`, `pointsdesc` — display.

## Database & files
No tables. Code is split into `modules/arvex/racefallenangel/` (`racefallenangel_install.php`, `_uninstall.php`, `_dohook.php` loads settings, one file per hook, `_checkcity.php`). Uninstall resets the race in `accounts`.

## Notes
- `racefallenangel_install()` includes the install file but does not return its result, so the "requires racevamp / alignment" refusal (`return false` inside the include) does not stop installation; the hooks are still registered.
- `get_align()` is called without including `modules/alignment/func.php`; this can be a fatal error depending on whether the alignment module loaded it earlier in the request.
- The defeat penalty applies to every `battle-defeat`, not just forest fights; wiping favor is much harsher than the text suggests.
- The race name contains a space ("Gefallener Engel") and is placed unencoded in the `setrace` URL.
- `racegefallenerEngel` (by Haku) is a different module with a similar name ("gefallener Engel"); running both gives two Fallen Angel choices.
