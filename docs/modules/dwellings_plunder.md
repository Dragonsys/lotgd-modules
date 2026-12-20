# Dwellings Plunder The Dwelling

`classic-lotgd/dwellings_plunder.php` · **Category:** Dwellings · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** dwellings 1.0
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Lets players break into other players' dwellings in the same village to steal gold from the coffers. Burglars may hit traps, dogs or sleeping residents.

## What it does
- In the Dwellings Registry a "Plunder" link appears next to occupied dwellings in the player's current village if: plundering is enabled for that type, the player has plundered fewer than `times` (default 2) times today, the dwelling has no `dwellings_pvp` guard, and the player is not the owner.
- After a last chance to back out, the player picks front door, window or back door (alignment -2 if the alignment module is active). A d6 roll (+1 for Dwarves and Elves) decides:
  1. Watchdog: lose 1 forest fight, flee.
  2. Trap: 1 to max hitpoints damage; if that kills, the player dies (news).
  3–4. A random sleeping resident wakes up and fights the burglar, using the resident's level, attack, defence, max hitpoints and weapon. The player's buffs are suspended.
  5–6. Nothing happens.
  Other modules (e.g. `dwellings_antiplunder`) can override the roll via the `dwellings_plunder_traps` hook.
- Beating a resident: 50% continue to the coffers, 50% flee empty-handed. Losing: lose `experienceloss`% (default 10) experience and all gold; news; the resident is mailed.
- At the coffers the burglar takes 1 to min(level × `gold`, coffers gold) gold (default 150 per level). The theft is logged in the coffers commentary and the owner gets a mail.

## Settings
| Setting | Description | Default |
|---|---|---|
| times | Plunder attempts per day (1–5) | 2 |
| experienceloss | Percent experience lost when killed by a resident | 10 |
| enablegold | Allow theft of gold | Yes |
| gold | Gold multiplier per level | 150 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| plunderedtoday | Plunder attempts today | – |

Dwelling type object pref `plunder` (Can this dwelling type be plundered?, default Yes).

## Hooks
- `newday` – resets the daily count.
- `dwellings-list-interact` – Plunder link in the registry.

Provides the `dwellings_plunder_traps` hook.

## Database & files
Updates `dwellings.gold`, posts to `coffers-<id>` commentary.

## Notes
- The module stores its state in `$session['user']['specialmisc']`, which other code also uses. `plunder_getout()` tries to clear it but lacks `global $session`, so it is not cleared.
- On defeat the player is sent to the Shades without `alive` being set to false.
- The plunder count is only incremented when the player reaches the door choice, not on aborts.
