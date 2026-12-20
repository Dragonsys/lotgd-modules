# Forehead Protectors

`classic-lotgd/forehead.php` · **Category:** Bio · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a village forehead-protector (Naruto headband) image at the top of a player's bio, chosen by race. On Shinobi Legends the "races" are the ninja villages.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): it shows a Naruto village headband chosen by the server's ninja-village races.

## What it does
- At the top of a bio page, if `modules/forehead/<race>.png` exists for the viewed character's race, it shows that image.
- Bundled images: Cloud, Grass, Leaf, Lightning, Mist, Rain, Rock, Sand, Snow, Sound, Star, Waterfall. Races with other names show nothing.

## Settings
None.

## Player preferences
None.

## Hooks
- `biotop` (priority 75): outputs the image.

## Database & files
Images in `modules/forehead/*.png`.

## Notes
- File names are case-sensitive on Linux; the race name must match the file name exactly.
