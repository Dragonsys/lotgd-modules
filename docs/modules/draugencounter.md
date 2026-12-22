# Draug Encounter

`classic-lotgd/draugencounter.php` · **Category:** Valhalla Specials · **Version:** 1.1 · **Author:** Eth (Lich Encounter), Valhalla modification by Kalisiin
**Requires:** None declared (needs the `valhalla` module, which provides the `ancienthall` event location)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A once-per-day event in Valhalla's Ancient Hall: a draug asks the dead player for a gem in exchange for a random boon.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the draug encounter out.

## What it does
- Event in the `ancienthall` location (chance `draugchance`, default 50), at most once per day.
- Players with no gems are ignored. Otherwise they may give a gem or decline.
- Giving a gem rolls 1–3: +1 grave fight ("torment") and +4–10 favor; +1 grave fight only; or +1–3 permanent max hitpoints.
- All navs return to `runmodule.php?module=valhalla&location=ancienthall`.

## Settings
| Setting | Description | Default |
|---|---|---|
| draugchance | Chance of encountering the draug | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seendraug | Met the draug today | 0 |

## Hooks
- `newday` – resets `seendraug`.
- Event hook `ancienthall` – chance from `draugencounter_test()`.

## Database & files
None.

## Notes
Converted from Eth's graveyard "Lich Encounter". `seendraug` is only set when a gem is given, so declining lets the event reappear the same day.
