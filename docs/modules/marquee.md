# Holiday Marquee

`classic-lotgd/marquee.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (pizza vouchers come from `hepzibah`; staff names from `stafflist` if active)

## Summary
A holiday-town food tent where players buy one meal a day for a small random buff or penalty. Meals and waiter costumes are configurable, so it can be reused for any holiday village.

## Resurrection compatibility
**Not planned for conversion.** The food tent belongs to a holiday town, and I'm not offering holiday or seasonal modules on Resurrection Enhanced.

## What it does
Adds "The Marquee" to the market section of the village nav in the configured village. A random staff member (from `stafflist` rank > 0, otherwise the barkeep or "MightyE") is shown serving food.

If the player has not eaten today and has at least `price` gold (default 5), they can order any configured meal. Outcome is random, 1 in 3 each:
- HP reduced to 85% (min 1).
- +1 forest turn, +2 if the player has 5 or fewer dragon kills.
- HP multiplied by 1.05.

If the player holds a pizza voucher (pref `voucher`, set by the `hepzibah` module) they can redeem it instead, for free: +2 forest turns, voucher used up. Either way the player is marked as having eaten; this resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | How much for a meal | 5 |
| marqueeloc | Where the marquee appears | main village name |
| meal1–meal7 | Names of meals (blank = not offered) | Stew, Ghoulash, Potatoes, Eyeballs, (blank), (blank), (blank) |
| suit1–suit7 | Names of waiter costumes | ghost, ghoul, pirate, cheerleader, huge blow-up pumpkin, skeleton, clown |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eatentoday | Has the user eaten today | 0 |
| voucher | Does the user have a free pizza voucher | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — resets `eatentoday`.
- `village` — adds the nav in the configured village.

## Database & files
None. Reads `accounts` and `module_userprefs` to pick a random `stafflist` member.

## Notes
- `$city` is read from `ghosttown` but never used.
- If all suit settings are blank, `$suits` is empty and the suit name will be empty.
