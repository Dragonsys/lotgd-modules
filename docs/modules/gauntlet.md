# The Gauntlet

`classic-lotgd/gauntlet.php` · **Category:** Village · **Version:** 1.1 · **Author:** Red Yates
**Requires:** None

## Summary
A village building where players pay gold and take random losses in charm, turns and health in exchange for a small permanent maximum hitpoint increase. A simple "trade resources for max HP" sink.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds "The Gauntlet" to the fight section of the village nav in the configured village.
- The keeper only lets you in if you have at least the gold cost (default 250), at least the *maximum* charm cost in charm, at least the *maximum* turn cost in turns, and you are under the daily and per-dragonkill visit limits. Otherwise you are told to go away.
- Entering costs the gold, then rolls randomly within the configured ranges:
  - Max HP gained: 2–4 (permanent, tracked in `extrahps`).
  - Charm lost: 2–5.
  - Turns lost: 1–2.
  - Current HP lost: 10–35% of current hitpoints (never drops below 1).
- Daily visit count resets on new day; per-DK count resets on dragon kill.
- Whether the gained max HP survives a dragon kill depends on `carrydk`.

## Settings
| Setting | Description | Default |
|---|---|---|
| visits | Visits allowed per day (0 = unlimited) | 1 |
| visitsdk | Visits allowed per DK (0 = unlimited) | 0 |
| goldcost | Gold cost | 250 |
| minhpadd | Minimum max HP to add | 2 |
| maxhpadd | Maximum max HP to add | 4 |
| mincharmcost | Minimum charm cost | 2 |
| maxcharmcost | Maximum charm cost | 5 |
| minturnscost | Minimum turns cost | 1 |
| maxturnscost | Maximum turns cost | 2 |
| minhpcost | Minimum health cost, percent of current HP | 10 |
| maxhpcost | Maximum health cost, percent of current HP (at 100 the player is left at 1 HP) | 35 |
| gauntletloc | Village where it appears | racetroll's village if cities and racetroll are active, otherwise the main village name |
| carrydk | Do max HP gained carry across DKs? | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Times visited today | 0 |
| seendk | Times visited this dragonkill | 0 |
| extrahps | Total extra max HP gained | (none) |

## Hooks
- `newday` — resets `seen`.
- `village` — adds the nav link in the configured village.
- `dragonkill` — resets `seendk`.
- `changesetting` — follows a village rename.
- `hprecalc` — subtracts gained HP from the DK hitpoint total; if `carrydk` is off, also removes them from `extra` and zeroes `extrahps`.

## Database & files
None.

## Notes
- The entry check uses the *maximum* charm and turn costs, so a player can't go negative on those. Gold is checked against the fixed cost.
- Hardening: the `enter` step relies on the nav flow (the link is only offered when the checks pass) rather than re-checking gold, charm, turns and visit limits itself.
