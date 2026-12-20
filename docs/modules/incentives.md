# Donation Incentives

`classic-lotgd/incentives.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Rolland
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Shows an admin-written "donation incentives" text page, linked from any of: character stats (popup), villages, the login page, the Lodge and the Shades.

## Resurrection compatibility
**Not planned for conversion.** A page asking players to donate; the game takes no payment, and contributor points are granted by staff.

## What it does
- Each link location has its own on/off switch, nav section header and link name.
- All links show the same `text` under the `header` title, with a nav back to where the player came from (village, lodge, login page, shades). The character stats link opens it in a popup.

## Settings
| Setting | Description | Default |
|---|---|---|
| text | Text to be displayed | empty |
| header | Header for incentives pages | Donation Incentives |
| dstats | Link in character stats | 0 |
| stathead | Stat section for the link | Donations |
| slink | Stat line title | Incentives |
| name | Link text in stats | View |
| dvillage | Link in villages | 0 |
| villagehead | Village nav section | Other |
| vlink | Village link name | Donation Incentives |
| dhome | Link on the home page | 0 |
| homehead | Home page nav section | Other Info |
| hlink | Home page link name | Donation Incentives |
| dlodge | Link in the Lodge | 0 |
| lodgehead | Lodge nav section | Other Info |
| llink | Lodge link name | Incentives |
| dshades | Link in the Shades | 0 |
| shadeshead | Shades nav section | Other |
| shadeslink | Shades link name (not used, see Notes) | Donation Incentives |

## Player preferences
None.

## Hooks
- `charstats`, `village`, `footer-lodge`, `footer-home`, `shades` – add the respective link.

## Database & files
None.

## Notes
- Sets `allowanonymous` and `override_forced_nav`; the pages only display the admin text, so this is harmless.
- The Shades link uses `slink` (the stats title) instead of `shadeslink`.
