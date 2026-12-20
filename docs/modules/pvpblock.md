# PvP Block

`classic-lotgd/pvpblock.php` · **Category:** PVP · **Version:** 1.2.1 · **Author:** CortalUX
**Requires:** None (optional `alignment`, `clanwar`)

## Summary
Restricts player-vs-player attacks by dragon-kill band and by clan, and punishes players who try to break the rules. Adds a "Rules on PvP" FAQ entry.

## What it does
- **DK bands:** unless `ownBand` is on, players may only attack others in the same of five DK bands (defaults: 0–3, 4–7, 8–12, 13–20, 21+).
- **Own clan:** `ownClan` = Never (default), Always, or Per Clan (each clan's `blockclan` pref).
- **Clan wars:** if `clanwar` is active and a war is on, players can't attack clans aligned to their own side.
- Restricted targets are hidden from the PvP list unless `showBad` is on. If a restricted attack is attempted, the player is redirected to a notice page instead:
  - **Band:** if attacking a lower band, the player gets the penalty (below) and −1 alignment (if `alignment` is active).
  - **Own clan / own side:** penalty, −1 alignment, and every member of the player's clan gets a mail (if `mailClan`).
  - News is posted if `addnews` is on.
- **Penalty:** adds `buff` days (default 5) to `msgshow`; applies "PvP Revenge" (attack/defence ×0.95, 60 rounds, survives new day) and takes `goldLose` gold from purse, then bank, then both. The penalty is re-applied every new day while days remain.
- FAQ page (also reachable logged-out) explains the clan and band rules and the player's band.

## Settings
| Setting | Description | Default |
|---|---|---|
| ownBand | Can players attack outside their band | 0 |
| ownClan | Can players attack their own clan (Never/Always/Per Clan) | 0 (Never) |
| mailClan | Mail the clan if a player attacks their own clan | 1 |
| addnews | Announce restricted PvP behaviour in the news | 0 |
| showBad | List restricted targets anyway | 0 |
| goldLose | Gold the player loses per penalty | 0 |
| buff | Days of penalty per restricted attempt | 5 |
| bandOne | Band one is DK 0 up to | 3 |
| bandTwo | Band two up to | 7 |
| bandThree | Band three up to | 12 |
| bandFour | Band four up to (band five is above) | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| msgshow | Days left of penalty | 0 |

**prefs-clans:**

| Preference | Description | Default |
|---|---|---|
| blockclan | Can members of this clan PvP each other (used in Per Clan mode) | 1 |

## Hooks
- `pvpadjust` — checks the chosen target and redirects to a notice if restricted.
- `pvpmodifytargets` — marks restricted targets invalid in the list.
- `newday` — counts down and re-applies the penalty.
- `validatesettings` — requires band limits to increase.
- `faq-toc` — adds the FAQ link.

## Database & files
None. `allowanonymous` and `override_forced_nav` are set so the FAQ works logged out; the notice pages call `do_forced_nav` themselves.

## Notes
- In `pvpadjust` the per-clan lookup uses `$result['clainid']` (typo), so Per Clan mode always reads the default for clan 0 when attacking; the list filter uses the right field.
- The clan mail uses `$result['name']` where `$result` is already the name string, so the target's name in the mail is wrong (first character / warning).
- In Per Clan mode with `ownBand` on and no `clanwar`, the list filter is skipped entirely, so same-clan targets are listed and only caught on attack.
- The "blockclan" label says "Can members PvP each other?" but a value of 1 means they are *blocked*.
- `goldLose` is charged every new day while the penalty lasts, not just once.
