# Add-A-HoF

`classic-lotgd/addahof.php` · **Category:** Administrative · **Version:** 3.01 · **Author:** DaveS
**Requires:** None
**Source:** addahof.zip from dragonprime-reborn.ca

## Summary
Lets the admin add up to eight extra Hall of Fame pages, each ranking players by a numeric pref from any other module, without writing code.

## What it does
- For each slot 1–8 with a nav name (`hofnavN`), a link is added under "Warrior Rankings" in the Hall of Fame.
- The page lists players whose `hofprefN` pref in module `hofmodN` is > 0, sorted by value (descending), `pp` per page with page navs. The header is `hofN` and the value column is titled `hofdescN`.
- Slot 1 comes set up for the Jobs module (`jobs` / `jobexp`, "Hardest Workers").

## Settings
| Setting | Description | Default |
|---|---|---|
| hof1 | HoF 1 page title | Hardest Workers In the Land |
| hofmod1 | HoF 1 module name (without .php) | jobs |
| hofpref1 | HoF 1 preference name | jobexp |
| hofdesc1 | HoF 1 value column title | Experience |
| hofnav1 | HoF 1 nav text | Hardest Workers |
| hof2–hof8, hofmod2–8, hofpref2–8, hofdesc2–8, hofnav2–8 | Same fields for slots 2–8 | (empty) |
| pp | Listings per page | 40 |

## Player preferences
None.

## Hooks
- `footer-hof`: adds the HoF links.

## Database & files
Reads `module_userprefs` and `accounts`.

## Notes
- The `hofN` and `hofmodN` setting strings have no comma before `text` (`...HoF?text|...`). The form shows "text" as part of the label and falls back to a plain text field. Cosmetic only.
- Module and pref names come from admin settings and are put into the SQL unquoted. Only admins can set them.
