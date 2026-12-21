# Bonus Interest

`classic-lotgd/interest.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** DaveS, idea by tarepanda
**Requires:** None
**Source:** interest.zip from dragonprime-reborn.ca

## Summary
Players can raise a personal "bonus interest rate" on their bank gold by donating to Elessa the Banker when they meet her in the forest. The bonus is paid on top of normal bank interest each (system) new day.

## Resurrection compatibility
**Not planned for conversion.** It only adds a bonus to bank interest through a forest encounter.

## What it does
- **Forest event** (chance `forest`, at most once per game day): if the player has at least `help` gold and is below the `max` rate, Elessa asks for `help` gold.
  - **Give** – pay `help` gold, bonus rate +1% (news item).
  - **Don't give** – if the player already has a bonus, it drops by 1%.
  - Otherwise (not enough gold or already at max) the player finds 1 to min(`help`, 250) gold on the ground and loses a forest turn.
- **Paying interest:** on new day the player gets `interest`% of their bank gold, unless their bank balance is at or above `gib` (when `gib` > 0). With `newday` = System Newdays, it is paid only on the first new day after each system new day.
- **Bank:** the main bank page shows the current bonus rate.
- Optionally reset to 0 on dragon kill (`dk`).
- Other modules can change the rate with `increment_module_pref("interest", ±1, "interest")`.

## Settings
| Setting | Description | Default |
|---|---|---|
| newday | Award bonus on System Newdays or Every Newday | System Newdays |
| dk | Reset bonus interest with each DK | 0 |
| max | Max bonus interest rate (%) | 10 |
| gib | Bank balance at which bonus interest stops (0 = unlimited) | 10000 |
| forest | Chance to meet Elessa in the forest (1–100) | 100 |
| help | Gold to give Elessa per +1% | 300 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| paid | Due bonus interest (system new day mode) | 0 |
| interest | Current bonus rate (%) | 0 |
| forest | Had the forest encounter today | 0 |

## Hooks
- `footer-bank` – shows the rate.
- `newday-runonce` – marks everyone as due for payment.
- `newday` – pays interest, clamps to `max`, resets the forest flag.
- `dragonkill` – optional reset.
- Event hook `forest` – Elessa (chance from `interest_chance()`).

## Database & files
Bulk-updates `module_userprefs` (`paid`) on each system new day.

## Notes
- `newday-runonce` checks `get_module_pref("newday")` (a pref that does not exist) instead of the setting; it always runs, which is harmless.
- The "found gold" branch removes a turn without checking the player has one.
- The default 10% daily bonus on up to 10,000 gold is generous compared with core interest; tune `max` and `gib`.
