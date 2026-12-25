# Banking Eagle

`classic-lotgd/bankeagle.php` · **Category:** Forest · **Version:** 1.2 · **Author:** CortalUX, based on Instabank by Arune
**Requires:** None (gem banking needs bankmod or bankgems)
**Source:** bankeagle.zip from dragonprime-reborn.ca

## Summary
An "Instant Bank" link in the forest: an eagle carries all the player's gold (and optionally gems) to the bank without returning to the village. Replaces the older `instabank` module. The gem part corrupts bank balances (see Notes).

## Resurrection compatibility
**Not planned for conversion.** A forest link that carries gold to the bank skips the trip back to town, which is part of the risk of carrying gold. Its gem banking also corrupts balances, so I removed the converted copy.

## What it does
- **Forest**: "Instant Bank" nav. If `dklimit` is set, only players with that many dragon kills **or fewer** may use it; others are told the eagle ignores them.
- Using it returns to the forest and:
  - deposits all gold on hand into `goldinbank`, unless the player is in debt at the bank;
  - if `gembank` is on and bankmod (or bankgems with a gem account) is active, deposits all gems into that module's `gemsinbank`;
  - per-day maximums `gold` / `gems` (0 = no limit) are tracked in prefs and reset each new day;
  - optionally shows `images/eagle.gif`.
- **New day**: resets the daily totals and shows a message that the eagle is ready (or ignores the player).
- **Install** (from `modules/bankeagle/bankeagle/readme.txt`): copy `modules/bankeagle/bankeagle/eagle.gif` to the game's `images/` folder, and uninstall/deactivate `instabank`.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldbank | Allow gold banking? | Yes |
| gembank | Allow gem banking? | Yes |
| dklimit | Dragon kill limit (0 = ignore) | 0 |
| gems | Maximum gems per day (0 = ignore) | 0 |
| gold | Maximum gold per day (0 = ignore) | 0 |
| eagleshow | Show the eagle image? | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gems | Gems deposited by eagle today | 0 |
| gold | Gold deposited by eagle today | 0 |
| showmsg | Show deposit message on next forest page (hidden) | 0 |

## Hooks
- `forest`: Instant Bank nav.
- `forest-desc`: performs the deposit and prints the result.
- `newday`: resets daily totals.
- A `forest-bank` case exists in the code but is never registered.

## Database & files
No tables. Writes `accounts.goldinbank` (via session) and the `gemsinbank` pref of bankmod/bankgems. Image `modules/bankeagle/bankeagle/eagle.gif`.

## Notes
- **Gem balance bug:** a gem deposit sets the bank module's `gemsinbank` to (gems the eagle carried today + this deposit) instead of adding to the existing balance. A player with banked gems loses them; a player with none gets the deposit counted twice. Disable `gembank` unless fixed.
- The daily limits do not cap a single deposit: the first deposit of the day is never reduced, and the partial-deposit branch only runs when the limit is already exceeded (giving a negative amount, treated as "too tired").
- The gem debug log prints the gold amount.
