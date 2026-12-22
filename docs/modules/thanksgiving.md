# Thanksgiving Special Treat in the village

`classic-lotgd/thanksgiving.php` · **Category:** Holidays|Thanksgiving · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** slayerguild 1.0 (Slayerguild by Sichae)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A seasonal village event: the player suddenly finds themselves at a Thanksgiving table and is healed to full HP. Meant to be activated only around Thanksgiving.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Random village event with weight max(5, 50 − dragon kills) + 50, i.e. 100 for new characters down to 55 for players with 45+ dragon kills (high compared with most events).
- If the player is hurt: shows a feast picture, "Happy Thanksgiving!", and restores HP to maximum.
- If at full HP: a harmless flavour text about an ugly old woman.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `village` – the feast event.

## Database & files
- Image `modules/thanksgiving/feast.jpg`, shown directly with an `<img>` tag.

## Notes
- The `slayerguild` requirement is not used anywhere in the code.
- There is no date check; it runs all year while active, so the admin must enable and disable it by hand.
- The event chance is very high; with it active the village event roll will often pick it.
