# Breakin Module

`classic-lotgd/breakin.php` · **Category:** Inn · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None (optional: `stocks`, `matthias`)

## Summary
Adds a hidden back door to the inn, reached from the capital's stables, letting players with PvP fights left try to sneak in and attack sleeping inn guests. Getting caught carries configurable penalties.

## What it does
- In the stables of the capital only, the description mentions an ivy-covered door. "Examine Door" is offered if the player has PvP fights left, has not broken in today, and is not feeling guilty.
- **Force the Door:** marks the break-in for today and (if `guilt` is on) sets guilt. 1 in 20 chance (once per character, ever) to find a diamond ring, which also adds 1 astuteness if the `matthias` module is active.
- **Look at the Ledger:** roll 0–100; if above `danger` (default 25) the player sees the inn's sleeping-player PvP list and can attack (via `pvp.php?act=attack&inn=1`). Otherwise Cedrik catches them:
  - put in the stocks (if `stocks` setting on; sets the `stocks` module's victim),
  - guards take `robloss`% of gold and gems (default 0),
  - lose 3 charm (if `losecharm`),
  - lose `hploss`% of current HP (default 50, minimum 1 HP left),
  - all PvP fights for the day wiped (if `wipepvp`),
  - a news line, and guilt set.
- **Guilt:** while guilty the player cannot use the inn's bartender, conversation, bard, room, or the dag/lottery/lovers/inncoupons/sethsong modules, and gets a message instead. Guilt lasts about two new days. If they dragon-kill while guilty, the messages become vague ("something you cannot remember").
- **Village:** while the caught player is still the stocks victim, the capital shows "<name> was put into the stocks for trying to break into the Inn!".
- Superusers with Edit Users get a "Safe look" link that skips the catch roll.

## Settings
| Setting | Description | Default |
|---|---|---|
| danger | Chance of being caught (%) | 25 |
| thisID | Account ID currently in the stocks for breaking in (internal) | 0 |
| wipepvp | Does getting caught wipe PvP fights | 1 |
| guilt | Will the player feel guilty and avoid the inn | 1 |
| stocks | Will the person caught be thrown in the stocks | 1 |
| losecharm | Lose charm for being caught | 1 |
| hploss | Percent of HP lost when caught | 50 |
| robloss | Percent of gold and gems the guards take | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| breaktoday | Has snuck in today | 0 |
| guilt | Days of guilt left | 0 |
| ring | Has found the diamond ring | 0 |

## Hooks
- `newday` – counts down guilt, resets `breaktoday`.
- `dragonkill` – flags guilt as "forgotten" after a DK.
- `inn` – blocks inn features while guilty.
- `stables-desc` – door description in the capital's stables.
- `stables-nav` – "Examine Door" link.
- `village` – stocks announcement; clears `thisID` when the stocks module or setting is off or someone else is in the stocks.

## Database & files
None.

## Notes
- Uses an undeclared pref `guiltydk`.
- Any unknown `op` value runs the "force the door" branch.
- Guilt is applied whenever the door is forced, even if the player is never caught.
- The pvpimmunity check is commented out, so players who opted out of PvP elsewhere can still use this.
