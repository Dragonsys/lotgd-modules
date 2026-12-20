# Add Monster Pics

`classic-lotgd/addmonsterpics.php` · **Category:** Pictures · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (only works while the `addimages` module is active)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a picture of each enemy above every battle round. It ships with about 860 Naruto-themed creature GIFs from Shinobi Legends, matched to creatures by name and level.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): the creature pictures it ships are Naruto-themed and matched to that server's creatures.

## What it does
- On every battle page, for each enemy in the fight, it looks for an image and prints all found images centred above the fight.
- If the enemy array has an `image` field (a Shinobi Legends core addition to creatures) that path is used directly.
- Otherwise it looks for `modules/addmonsterpics/<creaturename> Lv<creaturelevel>.gif` and shows it if the file exists.
- Only active while the `addimages` module is active and the player's own preference `user_addmonsterpics` is on (default on).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_addmonsterpics | Display Forest Enemy Images? | 1 (yes) |

## Hooks
- `battle` – prints the enemy images.

## Database & files
- `modules/addmonsterpics/`: 865 files, almost all `<Creature name> Lv<level>.gif` named after the Shinobi Legends creature list (e.g. `Akasuna no Sasori Lv15.gif`). One JPG (`Shikamaru%20and%20Temari%20Lv%209.jpg`) and a `Thumbs.db` cannot match the naming pattern.

## Notes
- File names must match the creature name exactly (including colour-free text) and the level, so on a standard game almost nothing will display unless you add your own images.
- Creature names and the `image` field are inserted into the `<img>` tag without HTML escaping; an apostrophe in a creature name breaks the `alt` attribute. Creature data is admin-controlled.
- An empty centred line is printed every round even when no image is found.
