# Three-Door Shuffle

`improbable-island/modules/example.php` · **Category:** Improbable Labs · **Version:** 2009-04-19, 0.1 · **Author:** Dan Hall
**Requires:** staminasystem; labs (Improbable Island player-created-modules area)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A heavily commented tutorial module written for Improbable Island players learning to make modules. It is a placeholder game with joke text and is not meant to be enabled on a live server.

## What it does
- **Labs (Improbable Central)**: "Three-Door Shuffle" link via the `labs-ic` hook.
- Once per day the player picks one of three doors:
  - Door 1: 50% +5 gold, else -5 gold (not below 0).
  - Door 2: 10% +1 gem and +250 gold; 90% a permanent "Full Of FailCake" buff (-10 HP per round).
  - Door 3: 90% +5,000 Stamina; 10% -50,000 Stamina.
- The intro shows the total times played (twice) and some test output of the `gender` module's `user_Gender` pref.
- `newday` resets the daily flag. "Go back where you came from" returns to `runmodule.php?module=labs`.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playedtoday | Played today | 0 |
| playedtotal | Total plays | 0 |

## Hooks
- `newday`: resets `playedtoday`.
- `labs-ic` (Improbable Island labs hook): adds the link.

## Database & files
Uses `modules/staminasystem/lib/lib.php` (`addstamina`, `removestamina`).

## Notes
- The FailCake buff has `rounds` -1 and no expiry, so it lasts until removed elsewhere (e.g. new day buff reset).
- The page shows placeholder and self-deprecating developer text to players.
- The gender test line uses the codes `` `N `` and `` `o ``, which are not stock 1.1.x output codes, and reads a `gender` module that is not in this repo.
- Its value is as documentation of the Improbable Island module API.
