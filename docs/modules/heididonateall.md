# Heidi Donate All

`classic-lotgd/heididonateall.php` · **Category:** Village · **Version:** 1.0 · **Author:** Qwyxzl
**Requires:** heidi 1.0
**Source:** heididonateall.zip from dragonprime-reborn.ca

## Summary
Adds a "Donate all" option to Heidi's well (core `heidi` module): give away all gold on hand, in the bank, or both, for a longer "Unselfishness" defense buff. It also lets indebted players wipe out a negative bank balance.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- "Donate all" appears at Heidi's place when allowed by the DK settings.
- Choices: **On hand**, **Bank** or **All** (hand + bank). The chosen balances are set to 0.
- If the donation is at least the threshold (see Notes), the player gets Heidi's buff "Unselfishness": defense x1.05, survives new day, 15 rounds plus extra rounds by donation size (up to 10 per full 1,000, 10,000 and 100,000 gold, so at most 45 rounds). It replaces any existing Heidi buff.
- A smaller positive donation gives only flavour text; a zero or negative amount gets Heidi's "you have not the affluence" text.
- The gold simply disappears; it is not passed to other players.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkmin | DK at which a player can donate all | 0 |
| levelmin | Level at which a player can donate all (1–15) | 10 |
| dkmax | DK at which the option disappears (0 = never) | 0 |

## Player preferences
None.

## Hooks
- `footer-heidi`: adds the Donate all link.

## Database & files
None.

## Notes
- **Exploit:** choosing "Bank" (or "All") with a negative bank balance sets `goldinbank` to 0, erasing bank debt for free.
- The buff threshold reads `get_module_pref("heidi", "addgold")` (arguments reversed; should be `("addgold", "heidi")`), so it always gets 0 and falls back to 10 x level gold.
- With `dkmax` = 0 (default) the option is always available and `dkmin`/`levelmin` are ignored. When `dkmax` is set, `levelmin` is compared with the player's DK count instead of their level.
- No daily limit and no check of Heidi's own "allow gift" rules.
