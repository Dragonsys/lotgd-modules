# Fund Drive Rewards

`classic-lotgd/funddriverewards.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** funddrive 1.1

## Summary
Rewards all players when the monthly fund drive (from `funddrive`) passes a target: extra forest fights each new day and/or cheaper healing.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Rewards depend on funddrive's donation percentage, which can never rise without payments. Details: Requires funddrive (funddriverewards.php:23-24) and reads its `funddrive_getpercent` hook (funddriverewards.php:41). funddrive is incompatible for a core reason (no payments recorded: CHANGES-FROM-1.1.2.md:19, no `paylog` insert anywhere in core), so the fund-drive target is never reached by real donations. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **New day** (if `giveff`): when the fund drive percent is at least `ffstartat`, every player gets 1 extra forest fight per `ffperpct` percent above that point (rounded up), up to `maxff`. Shown as "funddriverewards: N" in the turn breakdown. The explanation is printed on every new day, even when 0 fights are given.
- **Healer** (if `giveheal`): above `healstartat` percent, healing cost is reduced by `healperpct` percent per percent above that point, up to `maxheal` percent. The explanation is printed at the healer.

## Settings
| Setting | Description | Default |
|---|---|---|
| giveff | Give extra forest fights? | Yes |
| ffstartat | Starting at what percent of objective? | 100 |
| ffperpct | Give 1 fight per how many percent over start point? | 10 |
| maxff | Give no more than how many forest fights? | 10 |
| giveheal | Give reduced healing cost? | Yes |
| healstartat | Starting at what percent of objective? | 100 |
| healperpct | Percent to reduce cost per percent over start point | 1 |
| maxheal | Max percent to reduce healing cost | 10 |

## Player preferences
None.

## Hooks
- `newday` — adds extra forest fights.
- `healmultiply` — reduces the healing cost multiplier.
- Calls `funddrive_getpercent` (provided by `funddrive`) on every hook call.

## Database & files
None.

## Notes
- The `requires` text says funddrive is "not available for public release", but `funddrive` is in this repository.
- `funddriverewards_gcf()` multiplies common primes once each, so it is not a true greatest common factor; it only affects how the healing message is worded when `healperpct` is below 1.
- `ffperpct` of 0 would cause a division by zero.
