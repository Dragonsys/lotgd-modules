# The Watcher

`classic-lotgd/watcher.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** DaveS
**Requires:** None
**Source:** watcher0.zip from dragonprime-reborn.ca

## Summary
An admin cheat-monitoring tool. It ranks all players by gold, gems, charm, "corrected" hitpoints/attack/defense, weapon and armour values and alignment, and can system-mail chosen staff when a player crosses a threshold at new day.

## What it does
- **Where it appears**: for users with SU_EDIT_USERS, a "Monitoring Lists" nav section in the Grotto (`location` = Grotto or Both) and/or the Hall of Fame (`location` = HoF or Both): Watch Lists, Warning Lists, Disregard Lists and DK Point Spending. In the user editor (`user.php?op=edit`) it adds "Monitoring" and "DK Point Spending" for the edited player.
- **Watch lists** (one per enabled `listN` setting): every account ranked by the stat, paged by `pp` (default 40). Values at or above the warning threshold are shown in red. Each row links to the user editor and has a "Disregard" link.
  - Gold = gold on hand + bank (with breakdown).
  - Corrected max HP = maxhitpoints minus 10 per level and 5 per DK point spent on HP.
  - Corrected attack/defense = stat minus level, DK points and weapon/armour value.
  - Alignment (only if the `alignment` module is active) has good and evil lists.
- **Warning lists** show players whose warning has been sent; **Disregard lists** show players an admin marked to ignore, with a "Re-Evaluate" link to reset them.
- **Monitoring** page: one player's full stat breakdown, with a name search box.
- **DK point use**: how one player (or all players, paged) spent dragon points on HP, turns, attack and defense.
- **New day warnings**: for each enabled list with a non-zero `warnN` threshold, when the player reaches it, every account with the `receive` pref gets a system mail and the player's `warnN` pref is set to "Sent". It returns to "Not Needed" when the player drops below the threshold. "Disregard" players are not mailed again.

## Settings
| Setting | Description | Default |
|---|---|---|
| location | Where the watch lists appear: Grotto, HoF, Both | Grotto (0) |
| pp | Listings per page | 40 |
| list1 / warn1 | Total gold list / mail threshold (0 = none) | 0 / 0 |
| list2 / warn2 | Gems list / threshold | 0 / 0 |
| list3 / warn3 | Charm list / threshold | 0 / 0 |
| list4 / warn4 | Corrected max hitpoints list / threshold | 0 / 0 |
| list5 / warn5 | Corrected attack list / threshold | 0 / 0 |
| list6 / warn6 | Weapon damage list / threshold | 0 / 0 |
| list7 / warn7 | Corrected defense list / threshold | 0 / 0 |
| list8 / warn8 | Armour defense list / threshold | 0 / 0 |
| list9 / warn9 | Alignment list / mail if alignment >= X | 0 / 0 |
| warn10 | Mail if alignment is below X | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Allow this player to review allowed HoFs (not used by the code) | 0 |
| receive | Receive warning mails about players | 0 |
| warn1 … warn9 | Warning state per stat: Not Needed / Sent / Disregard | 0 |

## Hooks
- `footer-hof`: HoF monitoring links for SU_EDIT_USERS.
- `superuser`: Grotto monitoring links for SU_EDIT_USERS.
- `footer-user`: Monitoring / DK point links in the user editor.
- `newday`: threshold checks and warning mails.

## Database & files
No tables. Reads `accounts` and `module_userprefs`. List pages load every account row on each view.

## Notes
- Access to the run pages relies on the links being offered only to SU_EDIT_USERS (forced navigation); the run function itself has no superuser check.
- The player-name search on the Monitoring and DK pages puts the POSTed `name` into a LIKE clause unescaped (SQL injection on PHP 5.4+), though only staff reach the form.
- Bugs in the newday checks: the defense check sets `warn6` instead of `warn7` (so defense warnings repeat every day); the armour-defense mail reports weapon damage; the max-HP check sends two mails per recipient; the alignment check reads `get_module_setting("alignment","alignment")` (a setting, not the player's pref), always marks `warn9`, and `warn10` is never declared or set.
- Uses `each()`, removed in PHP 8.
