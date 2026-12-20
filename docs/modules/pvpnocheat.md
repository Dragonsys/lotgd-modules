# PvP NoCheat

`classic-lotgd/pvpnocheat.php` · **Category:** PVP · **Version:** 1.3 · **Author:** Daniel Kalchev
**Requires:** None
**Source:** pvpnocheat.zip from dragonprime-reborn.ca

## Summary
Hides PvP targets that share the attacker's browser ID (uniqueid cookie) or last IP address, to stop players farming their own alternate characters.

## What it does
- For each candidate PvP target, looks up its `uniqueid`, `lastip` and location. If the ID matches and `sameid` is on, or the IP matches and `sameip` is on, the target is marked invalid.
- If any such "clones" are in the attacker's location, an optional message is shown (`sameidmsg` / `sameipmsg`) and the count is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| sameid | Hide same-ID players | 1 |
| sameidmsg | Message when same-ID players are found (`%s` = count) | `You see %s clones of yourself sleeping here, sharing your ID.` |
| showsameidmsg | Show the same-ID message | 1 |
| sameip | Hide same-IP players | 1 |
| sameipmsg | Message when same-IP players are found (`%s` = count) | `You see %s clones of yourself sleeping here, sharing your IP.` |
| showsameipmsg | Show the same-IP message | 1 |

## Player preferences
None.

## Hooks
- `pvpmodifytargets`: marks matching targets invalid.

## Database & files
Reads `accounts` (one query per target).

## Notes
- The messages and the ID debuglog use misspelled variables (`$nameidnames`, `$nameipnames`), so the count shows as empty.
- Missing braces: the same-IP `debuglog` runs on every target list, even when no clones were found.
- Uses `each()`, removed in PHP 8.
- Shared IPs (households, schools, mobile carriers) also hide legitimate targets.
