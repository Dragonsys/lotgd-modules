# Fighting Zone (Shades) and Clanhall Shades

`classic-lotgd/fightingzone_shades.php` · **Category:** Village · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The dead-player version of the Fighting Zone: role-play fight chat rooms in the Shades. It also lets dead clan members visit their clan hall.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Shades version either.

## What it does
- In the Shades: "Battlefield → Undead Fighting Zone" link. Players with a clan rank also get "Places → Visit Clanhall" (`clan.php`).
- Main undead zone (commentary section `fightingzone_shades`) plus seven grounds: Fresh Meat, Vengeance, Fire Forest, Nature Calls, Volcano, Rain, Spooky (sections `fight_shades-1` to `-7`), each with a short description and a 20-line commentary area.
- Shows the same rules reminder and wiki link as the living Fighting Zone.

## Settings
None.

## Player preferences
None.

## Hooks
- `shades` (priority 50): zone link and clan hall link.

## Database & files
Commentary sections `fightingzone_shades` and `fight_shades-N`. No images.

## Notes
- Letting dead players open `clan.php` bypasses the normal rule that the clan hall is for the living; check that your core handles dead players there.
- The rules URL points to the defunct Shinobi Legends wiki.
