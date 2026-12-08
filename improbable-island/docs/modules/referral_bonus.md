# Referral Bonus

`improbable-island/modules/referral_bonus.php` · **Category:** Lodge · **Version:** 2010-02-08 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Meant to give a player's referrer donator points as the referred player keeps logging in. As written, it never pays out with the default settings.

## What it does
- Intended: every `daysperbonus` new days of the referred player, the account that referred them gets `pointsperbonus` donator points.
- Actual: on new day, the code only acts if `days` is already at or above `daysperbonus`; it then increments, pays, and clears `days`. Since `days` starts at 0 and is never incremented otherwise, with `daysperbonus` = 1 nothing ever happens. With `daysperbonus` = 0 it pays every new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| daysperbonus | New days needed before triggering a bonus | 1 |
| pointsperbonus | Donator points awarded per bonus | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| days | Counter towards the next bonus | 0 |

## Hooks
- `newday` – the (broken) counter and payout.

## Database & files
Updates `accounts.donation` for the referrer.

## Notes
- The counter logic is inverted (the increment belongs outside the `if`). Fix that before relying on it.
- Players without a referrer still run the update against `acctid=0`, which does nothing.
- Stock-compatible otherwise.
