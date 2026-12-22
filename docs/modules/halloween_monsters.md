# Holiday - Monsters at Halloween

`classic-lotgd/halloween_monsters.php` · **Category:** Holidays|Halloween · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
During a set date range, replaces the names, weapons and messages of forest enemies with Halloween monsters (ghosts, zombies, witches and so on), with a picture for each. The default dates make it never activate until the admin sets them.

## Resurrection compatibility
**Not planned for conversion.** Seasonal modules such as this Halloween monster set are not on my list for Resurrection Enhanced.

## What it does
- When a forest fight starts and today is between `start` and `end` (current year), every enemy keeps its stats but gets a random monster's name, weapon, death message and an image path.
- The monster group depends on the player's level: group A for levels 1–5, B for 6–10, C for 11+.
- 188 monsters are inserted on first install (62–63 per group), with Naruto-themed jokes in places.

## Settings
| Setting | Description | Default |
|---|---|---|
| start | Activation start date (mm-dd) | 10-31 |
| end | Activation end date (mm-dd) | 10-08 |

## Player preferences
None.

## Hooks
- `forestfight-start` – swaps enemy names/weapons/messages and adds an `image` field.

## Database & files
- Creates table `monsters` (id, creaturename, creaturecategory A/B/C, creatureweapon, creaturedying, creaturewin) and fills it on first install. The table is not dropped on uninstall.
- Images: `modules/halloween_monsters/images/GroupA|GroupB|GroupC/<group>_<name>.gif` (188 GIFs included, one per monster). The module only sets `$enemy['image']`; showing it needs a core or module that displays that field.

## Notes
- **Default dates never match:** end (10-08) is before start (10-31), so set e.g. `10-24` / `11-01` before use. Ranges across New Year are not possible.
- `forestfight-start` and the enemy `image` field are not stock 1.1.x hooks/fields; in this repo the hook is fired by `eliteforest`, otherwise a Shinobi Legends core change is needed.
- Uses `ORDER BY RAND()` once per enemy, which is fine for this small table.
