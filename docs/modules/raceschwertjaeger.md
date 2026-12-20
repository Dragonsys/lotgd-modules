# Race - Schwertjaeger

`classic-lotgd/raceSchwertjaeger.php` · **Category:** Spezialrassen · **Version:** 1.0 · **Author:** Haku
**Requires:** None (`cities` optional for the home village)
**Source:** Races__raceShwertjaeger.zip from dragonprime-reborn.ca

## Summary
A German-language player race ("sword hunters") with its own village, Khorinis. It gives attack and defence bonuses and can optionally cost donation points to pick. Several of the advertised perks (extra gems, less gold) are not actually hooked up.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Offered on the race choice screen when the player has at least `mindk` dragon kills (default 0) and at least `cost` unspent donation points (default 0). Choosing it deducts `cost` donation points.
- **Own village** (`villagename`, default Khorinis) when `cities` is active: travel links from the capital ("Safer Travel") and other cities ("More Dangerous Travel"), a superuser travel link, custom German village text, clock, calendar line and newest-player line, and its own commentary section `village-Schwertjaeger`. New characters start there and become its newest resident.
- **Combat buff "Schwertjaegerreflexe"** (every new day, permanent, also in PvP and training): defence raised by about 2+floor(level/5) points and attack multiplied by 1 + (2+floor(level/5))/defence.
- **Mine:** `minedeathchance`% (default 20) chance to die in the mine, with a German save message.
- **PvP defence:** when a Schwertjaeger is attacked, their defence is raised by 2+floor(level/5) and their HP reduced by 5%.
- **Hall of Fame/points page:** if `mindk` or `cost` is set, a line saying how many DKs and donation points the race needs.
- Renaming the village moves all players and `cities` home-city prefs to the new name. Uninstall moves players back to the capital and resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Schwertjaeger village | Khorinis |
| minedeathchance | Chance to die in the mine (%) | 20 |
| gemchance | Chance to find a gem per forest win (%) | 5 |
| gemmessage | Message when finding a gem | `&Your Schwertjaeger nose wiggles and tickles, you notice a `%gem`&! |
| goldloss | How much less gold (%) a Schwertjaeger finds | 10 |
| mindk | DKs required to choose the race | 0 |
| cost | Donation points required to choose the race | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection (DK/donation check) and setup, charges donation points.
- `newday` — racial buff, home city check.
- `villagetext` — custom village text in Khorinis.
- `travel` — travel links to the village.
- `charstats` — Race line.
- `validlocation`, `moderate` — registers the village and its commentary section.
- `changesetting` — moves players when the village is renamed.
- `raceminedeath` — mine death chance and message.
- `pvpadjust` — defender defence/HP adjustment.
- `pointsdesc` — DK/donation requirement line.

## Database & files
None of its own. Updates `accounts.location`, `accounts.race` and `module_userprefs` (cities homecity).

## Notes
- `battle-victory` and `creatureencounter` handlers exist but are never registered in install, so the gem bonus (`gemchance`, `gemmessage`) and gold loss (`goldloss`) do nothing.
- `pvpadjust` writes to `creatureattacl` (typo), so the intended PvP attack boost has no effect.
- The buff's `atkmod` divides by `<defense>` instead of `<attack>`.
- Village text references undefined variables `$hallen` / `$Hallen`, leaving blanks (and PHP notices).
- The donation cost is charged in `setrace` with no re-check; it only fires once on race selection, so this is fine in normal flow.
