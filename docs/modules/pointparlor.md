# Point Parlor

`classic-lotgd/pointparlor.php` · **Category:** Lodge · **Version:** 20050509 · **Author:** sixf00t4, modified by Danilo Stern-Sapad & Lonny Luberts
**Requires:** None (optional: odor, bladder, usechow, potions, secondweapon)
**Source:** pointparlor98.zip from dragonprime-reborn.ca

## Summary
A Lodge shop where players spend donation points on permanent stat boosts, gold, experience, favor, items for other modules, a level-20 weapon/armor, and extra new days. Also shows a PayPal donate button and snail-mail donation address at the top of the Lodge. The main file uses a short open tag.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The Lodge points shop works, but its "New Day" item and its PayPal donate button do not. Stored extra new days send the player to `newday.php` (`pointparlor.php:49-51,95-99`), and `resurrection_newday_eligible()` (`lib/newday_daily.php:126-131`) refuses them. PayPal is disabled because payments were removed (`docs/CHANGES-FROM-1.1.2.md`, "Removed or disabled surfaces"). The other perks are unaffected. The core paths are in the Resurrection v1.1.0 source.

## What it does
- **Lodge nav** "Point Parlor". Prices (donation points):

| Item | Cost | Effect |
|---|---|---|
| Strength | 10 | +1 attack (permanent) |
| Hardskin | 10 | +1 defense |
| Health | 15 | +1 max HP, full heal |
| Charm | 10 | +10 charm |
| Endurance | 5 | +5 forest fights |
| Wealth | 5 | +1000 gold |
| Experience | 15 | +500 experience |
| Favor | 20 | +100 favor |
| Deodorant (odor) | 15 | 10 days without odor |
| Depends (bladder) | 15 | 10 days with empty bladder |
| Breakfast bar (usechow) | 15 | 10 days without hunger |
| Portable potion (potions) | 5 | +1 potion, max 5 |
| Ammo (secondweapon) | 5 | +2 ammo |
| Mega Magic Sword | 50 | weapon damage 20 |
| Mega Magic Armor | 50 | armor defense 20 |
| New Day | 25 | one stored extra new day |

- Stored new days appear as "New Day (N)" in the village and the Shades and redirect to `newday.php` when used.
- Deodorant/diapers/breakfast bars are counted down each new day and reset the other modules' odor/bladder/hunger prefs in the village and at new day.
- **Lodge header**: PayPal "Donate" form (if the core `paypalemail` setting is set; uses `payment.php` as notify URL if present) and the snail-mail address from settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| owner | Parlor owner's name | Robert |
| smname | Name for mail donations | (empty) |
| smaddress | Address | (empty) |
| smaddress2 | City/State/Zip | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| deoderant | Days of deodorant left | 0 |
| depends | Diapers left | 0 |
| breakfastbar | Breakfast bars left | 0 |
| newdays | Stored new days | 0 |

## Hooks
- `lodge`, `pointsdesc` (registered, not handled), `newday`, `village`, `header-lodge`, `shades`. A `referral` case exists but is never registered.

## Database & files
No tables. Run code in `modules/lib/pointparlor.php`; readme `modules/pointparlor/readme.txt`. Expects `images/paypal.gif`.

## Notes
- `modules/pointparlor.php` starts with `<?` instead of `<?php`; with `short_open_tag` off it does not load.
- The Mega Magic Sword "already owned" check compares the **armor** name, so the sword can be bought repeatedly.
- The weapon/armor purchase sets their resale value to 0 and replaces the old item without refund.
- `usenewday` does not check that `newdays` is above 0 (relies on the nav only showing then).
