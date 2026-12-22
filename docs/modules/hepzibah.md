# Hepzibah the Spook

`classic-lotgd/hepzibah.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None declared; the voucher only works with the `marquee` module.

## Summary
A Halloween village event: a creepy old woman hands the player a free pizza voucher for the Marquee.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
In the configured village only, the event may fire. If `marquee` is installed and the player has no voucher yet, she gives one (sets `marquee`'s `voucher` pref to 1). Otherwise she just asks if you're enjoying your visit. No choices.

Event chance: max(1, (500 − dragonkills) / 5), i.e. 100 for a new player, falling with DKs; 0 outside the configured village.

## Settings
| Setting | Description | Default |
|---|---|---|
| hepzibahloc | Where Hepzibah appears | main village name |

## Player preferences
None (writes the `marquee` module's `voucher` pref).

## Hooks
- `changesetting` — follows a village rename.
- Event hook `village` (chance from `hepzibah_test()`).

## Database & files
None.

## Notes
- No `hepzibah_run()` function is defined; harmless since the event has no links.
