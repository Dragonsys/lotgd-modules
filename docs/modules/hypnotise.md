# Hypnosis

`classic-lotgd/hypnotise.php` · **Category:** Tournament · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (only fires with tourneylock)
**Source:** hypnotise.zip from dragonprime-reborn.ca

## Summary
A forest event for tournament play: a brownie offers to hypnotise new players, boosting their experience.

## Resurrection compatibility
**Not planned for conversion.** It only gives new players experience during tournament play, and it needs `tourneylock`.

## What it does
- Forest event with chance 100, but only for players with 0 dragon kills while the `tourneylock` module is active and its `tourneyon` setting is 1; otherwise chance 0.
- **Drink the liquid:** the player passes out, then wakes up with experience = (experience + 50) × 1.5.
- **Run away:** nothing happens.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seentoday | Has seen her today | 0 |

## Hooks
- `newday` – resets `seentoday`.
- Event hook `forest` – chance from `hypnotise_test()`.

## Database & files
None.

## Notes
- `seentoday` is set but never checked, so the event can repeat any number of times a day; each acceptance multiplies experience by 1.5.
