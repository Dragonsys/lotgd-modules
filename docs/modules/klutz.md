# Village Klutz

`classic-lotgd/klutz.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None

## Summary
A tiny village event: a clumsy lady bumps into the player, who helps her pick up her things and may be rewarded with a gem.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
When the event fires, there's a 1-in-4 chance of receiving 1 gem, at most once per day. No choices.

Event chance: max(1, (200 − dragonkills) / 2), so 100 for new players, falling with DKs.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotgem | Has player received a gem today | No |

## Hooks
- `newday` — resets `gotgem`.
- Event hook `village`.

## Database & files
None.

## Notes
None.
