# Reward the Shadows

`classic-lotgd/rewardtheshadows.php` · **Category:** Made By Night · **Version:** 1.7 · **Author:** Night
**Requires:** None
**Source:** rewardtheshadows.zip from dragonprime-reborn.ca

## Summary
A Shades link where a spirit offers dead players a random gift box: favor, extra torments, or (intended) a new weapon or armor name.

## Resurrection compatibility
**Not planned for conversion.** A thin gift box of favor, torments or an equipment rename.

## What it does
- "Flourishing Spirits" appears in the Shades. The player can accept a gift or leave.
- On accepting, one of five results (equal odds):
  1. The spirit is offended by "Gimmie" and sends you away (nothing).
  2. `minfavor`–`maxfavor` favor (default 10–50).
  3. `mingravefights`–`maxgravefights` extra torments (default 2–4).
  4. Weapon renamed to `newweapon` (does not actually work, see Notes).
  5. Armor renamed to `newarmor` (does not actually work).
- Attempts reset on each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| attempts | Times a reward may be reaped per day | 1 |
| mingravefights | Min gravefights to get | 2 |
| maxgravefights | Max gravefights to get | 4 |
| minfavor | Min favor to get | 10 |
| maxfavor | Max favor to get | 50 |
| newweapon | Name of the new weapon | Shadow Sword |
| newarmor | Name of the new armor | Shadow Cape |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| attempts | Attempts made today | 0 |

## Hooks
- `footer-shades`: the link.
- `newday`: resets attempts.

## Database & files
None.

## Notes
- The limit check uses `>` instead of `>=`, and results 2–5 increment the counter twice, so the real number of tries per day depends on what is rolled (with `attempts`=1, at least two tries).
- Results 4 and 5 use `==` (comparison) instead of `=`, so the weapon/armor is never changed; the text also prints a literal `%s`.
