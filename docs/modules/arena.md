# Gladiator Arena's

`classic-lotgd/arena.php` · **Category:** Village · **Version:** 1.4 · **Author:** Kalazaar
**Requires:** None (the Magical Arena half needs the separate `magicarena` module)
**Source:** arena.zip from dragonprime-reborn.ca

## Summary
A "Battlegrounds" in the village where registered players challenge each other to turn-based, real-time duels that do not affect their real hitpoints or kill them. Wins and losses are tracked in a Hall of Fame. The Magical Arena side is supplied by the companion `magicarena` module.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning a conversion of the Gladiator Arena.

## What it does
- **Village**: "Battlegrounds" nav (gate section). While a player has a pending challenge, an "Arena Challenge" nav and a "You have been challenged" line appear.
- **Battlegrounds** page: links to the PvP Arena (`name`) and the Magical Arena (`name2`); "viewing areas" are announced as coming soon.
- **PvP Arena**:
  - Shows the "current champion" and Register / Challenge / Deregister navs and a rules page.
  - **Challenge** lists registered players who are online, one level below to two levels above, and not on the same IP or browser id. Picking one stores a battle row with both players' current max HP (capped at 50 × dragon kills), attack and defense, and mails the opponent.
  - The opponent accepts or declines from the village. Players then alternate "Fight" turns; each hit compares random fractions of both players' attack and defense, with a 2 in 15 chance of a bonus hit (7% of the target's arena HP). Negative results are "ripostes" that hurt the attacker.
  - If a side makes no move for 180 seconds the other is awarded the win.
  - Winning adds a PvP win (news line); losing adds a loss. Nobody dies, and gold/experience are not affected.
- **Hall of Fame**: "Warrior Rankings > PVP Arena" lists top `list` (default 25) players by PvP wins.
- New day resets a stuck "challenged" state back to registered.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Arena name | PVP Arena |
| name2 | Arena 2's name | Magical Arena |
| arenaloc | Where does the Arena appear (follows village renames) | game's village name |
| list | How many on HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pvpreg | Registered in PvP arena (no / yes = challenged / attackable) | 0 |
| fight | Fight status (firsthit / waiting / atk / none / acceptdecline) | 3 |
| battleid | Current battle id | 0 |
| cancelled, min, timeout, lasthit, bonushit | Internal battle state | – |
| magicreg, mfight, mbattleid, mcancelled, mmin, mtimeout, mlasthit, mbonushit | Same, for the Magical Arena | – |

## Hooks
- `changesetting`: follows a village rename for `arenaloc`.
- `village`: Battlegrounds and challenge navs; resets fight state.
- `newday`: resets pending challenges.
- `footer-hof`: PvP Arena ranking nav.

## Database & files
- Creates `arena` (one row per battle: ids, names, level, HP/attack/defense for both) and `arenastats` (per-player PvP, magic and unused colosseum win/loss counts). Both are dropped on uninstall, which also wipes the `magicarena` module's data.
- `modules/arena/arena.php`: all page logic for this module.
- `modules/arena/magicarena.php`: page logic of the separate **magicarena** module (it is included by `modules/magicarena.php`, not by arena). See that module's doc.

## Notes
- **Village nav bug:** the `arenaloc` check has no braces, so only the `tlschema()` call is conditional; the Battlegrounds nav appears in every village.
- The HP cap is 50 × dragon kills, so a player with 0 DKs fights with 0 HP and loses at once.
- The champion query uses `ORDER BY 'pvpwins'` (a quoted string), so the "champion" shown is arbitrary.
- Character names are inserted into SQL unquoted-escaped; names with an apostrophe break the challenge.
- The challenge mail uses an undefined `$name` for the arena name; `$bonus` is used uninitialised when no bonus hit occurs; queries read `wp1`/`ar1` columns that do not exist.
- The damage formula multiplies the attack difference by the defense difference, so results swing oddly (two negatives give a positive hit).
- **In the bundled magicarena helper** (`modules/arena/magicarena.php`, used by the magicarena module): the ingredient-sell and potion-sell forms trust POSTed quantities with no check against what the player owns, so a crafted POST can sell any number of items for unlimited gold (1000 per ingredient by default) or gems.
