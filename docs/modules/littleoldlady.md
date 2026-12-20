# The Little Old Lady

`classic-lotgd/littleoldlady.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** littleoldlady.zip from dragonprime-reborn.ca

## Summary
A village event: a little old lady with groceries walks by and the player can help her, trip her or ignore her. Most outcomes are flavor or small charm changes, but helping has a 1 in 6 chance of instant death.

## What it does
Village event with weight `chance` (default 50), once per game day.
- **Help her** (1 in 6 each): whacked with a cane (-1 HP if above 1, -1 charm); escort her home; she ignores you; she yells "Pervert!" (-1 charm); bag of dead rats; or she drags you into her house and you die (news line, sent to the Shades, no other loss).
- **Trip her** (always -1 charm), 1 in 3 each: she falls (news line); she hops over it (1 in 3 chance of finding a gem); she trips you back and beats you (news line).
- **Do nothing**: flavor only.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance of seeing her | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenlittleoldlady | Seen the little old lady today | 0 |

## Hooks
- Event hook `village` – chance `chance`, 0 if already seen today.
- `newday` – resets the daily flag.
- `changesetting` – registered but not handled.

## Database & files
None.

## Notes
- `case village:` uses a bare constant; it works on PHP 7 (with a notice) but is a fatal error on PHP 8.
- Charm can go below zero.
- Helping, the "good" choice, carries the only death risk; trip outcomes include a possible gem.
