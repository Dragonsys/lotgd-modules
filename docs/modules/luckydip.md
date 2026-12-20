# Lucky Dip

`classic-lotgd/luckydip.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (optionally gives a calle shell to `calletrader`)

## Summary
A cheap village stand where players pay a few gold for a random prize. Small, harmless gold sink with a few tries per day.

## Resurrection compatibility
**Not planned for conversion.** It has almost no content.

## What it does
Adds "Lucky Dip" under the tavern section of the village nav in the configured village. The player picks the small box (`cost`, default 2 gold) or the large box (`lcost`, default 5 gold). Each play counts against `tryallowed` (default 3 per day).

Prizes:
- **Calle shell:** 1 in 50 for the small box, 1 in 25 for the large box. Adds 1 to `calletrader`'s `callecount` pref.
- Otherwise one of four outcomes at 25% each: 1 gem; 10 gold; a cheap toy (nothing); or an iced cookie.
- **Cookie:** if HP is at most 110% of max, HP is multiplied by 1.05, and there is a 1 in 4 chance of +1 forest turn.

Apart from the calle shell chance, the two boxes give identical prizes. The try count resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| tryallowed | How many tries may the player have? | 3 |
| cost | Price to play small | 2 |
| lcost | Price to play large | 5 |
| luckydiploc | Where the stand appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| trytoday | How many times the player has tried today | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — resets `trytoday`.
- `village` — adds the nav in the configured village.

## Database & files
None.

## Notes
- The calle shell prize writes `calletrader`'s pref even if that module is not installed or active.
- Gold is only checked against the small price before playing; the large box separately checks `lcost` and shows a refusal if you cannot afford it.
- The cookie can leave HP as a fractional value and can push HP slightly above max.
