# Bio Avatars

`classic-lotgd/avatar.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Hunter's Lodge purchase that lets players pay donator points for a race/gender portrait shown at the top of their bio page. Ships with three image sets.

## Resurrection compatibility
**Not planned for conversion.** Player avatar pictures are not planned; this one sells portraits from three bundled image sets for donator points.

## What it does
- **Lodge:** shows "Bio Avatar Picture (cost points)" before purchase, or "Change Avatar Picture (changecost points)" after, plus "View Bio Avatar Gallery". The lodge points list gets a description line.
- **Purchase/change page:** shows the player's own race and gender image from every set side by side (three per row) with radio buttons. If the player has enough unspent donator points, a Purchase/Change button appears; choosing a set deducts the points and saves the set.
- **Gallery:** lists the image sets; picking one shows male and female images for every race returned by the `racenames` hook.
- **Bio:** if the viewer has "Show avatars in user bios" on and the bio owner has bought an avatar, the image (with the set's copyright line and "Licensed for use in LoTGD") appears in a collapsible "Avatar" nav section. The image always follows the character's current race and sex; if a race has no image in the set, `default.gif` is shown.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donator points to buy an avatar | 500 |
| changecost | Donator points to change the avatar | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has the player bought an avatar yet | 0 (declared as `bool,0`, see Notes) |
| setname | Image set in use | vixy1 |
| user_seeavatar | Show avatars in user bios (player-editable) | 1 |

## Hooks
- `lodge` – purchase/change and gallery links.
- `pointsdesc` – describes the avatar purchase in the lodge points list.
- `biotop` (priority 20) – shows the avatar in bios.

## Database & files
- `modules/avatar/default.gif` – fallback image.
- Image sets, each a folder with `<race>-<male|female>.gif` (lowercased race name) and a `setinfo.php` defining `$setindex` (sort order), `$setname` and `$setcopy` (credit HTML):
  - `vixy1` – "Set 1", (c) 2004-2005 Michelle Dockrey
  - `vixy2` – "Set 2", (c) 2004-2005 Michelle Dockrey
  - `wit1` – "Set 3", (c) 2005 Whitney Spencer
  - Each covers dwarf, elf, felyne, human, storm giant and troll. Add a set by dropping in a new folder with a `setinfo.php`.
- No tables.

## Notes
- **Bug:** the lodge link for a first purchase passes `cost=changecost`, so a new avatar costs 25 points instead of 500 from that link (the gallery link uses the right price).
- Hardening: the price travels in the URL (`cost` query parameter) instead of being read from settings at the save step, and `op=yes` never checks the available points again. Core only allows the exact URLs offered, so players cannot change the price; the real problem is the wrong first-purchase price above.
- The chosen set comes from POST (player-controlled) without checking it is a real set folder; the value is used in an image path and in `require("modules/avatar/$set/setinfo.php")`, guarded only by a `file_exists` check on the image.
- Pref `bought` is declared `bool,0` instead of `bool|0` (default ends up blank, which still reads as false).
- Uses `each()`, removed in PHP 8.
