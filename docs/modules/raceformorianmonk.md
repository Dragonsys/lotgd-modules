# Race - Formorian Monk

`classic-lotgd/raceformorianmonk.php` · **Category:** Races · **Version:** 1.0 · **Author:** DaFish
**Requires:** specialtymonkskills 1.6; racetroll (checked at install)
**Source:** Races__raceformorianmonk.zip from dragonprime-reborn.ca

## Summary
A monk race living in the Troll village, built from the core Felyne code. It has a defense bonus and a chance to recharge Monk specialty uses after forest fights. Its uninstall wrongly resets all Felyne players (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `racetroll` is installed.
- **Race choice:** offered with at least `mindk` dragon kills (0). Home city is the Troll village (capital if inactive); new characters (age 0) are moved there.
- **Combat buff "Deep Meditation"** (each new day, permanent, PvP and training): defense +2+floor(level/3).
- **Forest victory:** players with the Monk specialty (`MN`) get a `usechance`% (5) chance to regain one Monk use point, if their uses are below the normal daily amount (skill/3 + specialty bonus).
- **PvP:** when attacked, +2+floor(level/5) defense; `adjuststats` shows the same.
- **Mine:** `minedeathchance`% (40), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Monks to die in the mine | 40 |
| usemessage | Message on recharging a specialty use | Your able to clear your mind ... restore one of your Monk use point! |
| usechance | Percent chance of a recharge on forest victory | 5 |
| mindk | Dragon kills needed | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff, fixes home city.
- `battle-victory` — Monk use-point recharge.
- `pvpadjust`, `adjuststats` — PvP defense.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Reads and writes `specialtymonkskills` prefs `skill` and `uses`.

## Notes
- **Uninstall bug:** the SQL resets `race='Felyne'` instead of `'Formorian Monk'`, so uninstalling this module strips the race from every core Felyne player, while Formorian Monks keep theirs.
- The text link in the race list points to `setrace=Felyne` (left from the template); if `racecat` is active that link is valid and makes the player a Felyne. The nav-menu entry is correct.
- The use-point recharge does not check the race, so any Monk-specialty player of any race gets it.
- `if ($session['user']['specialty'] = $spec)` is an assignment, harmless here because the value was already checked.
