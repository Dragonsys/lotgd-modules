# Rumors

`classic-lotgd/rumors.php` · **Category:** Dragon Expansion · **Version:** 1.01 · **Author:** DaveS
**Requires:** dragoneggs 1.0
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Part of the Dragon Eggs expansion: while searching for dragon eggs, players pick up "rumors" (quests) that they dispel at a fixed place in town for charm, gems or dragon egg points. One rumor per dragon kill.

## What it does
- The rumor itself is assigned by the dragoneggs module (pref `rumors` 1–9). The character stats show the current rumor; in villages it links to a status page.
- Each rumor adds a "Rumor" link on one page; completing it sets `rumors` to -1 and counts toward `solved`:
  1. **Healer – Blood Shortage:** at full HP, donate all but 1 hitpoint; 500 total donated gives +5 charm.
  2. **Training – Failed Recruiting:** give 1 dragon egg point and 5 gems for +5 charm.
  3. **Bank – Solvency:** invest 500 gold at a time; 3 successes (60% each) give +5 charm.
  4. **Stables – Abandoned Animals:** spend 25 forest fights total (form entry) for +5 charm.
  5. **Hall of Fame – Impending Invasion:** spend 6 dragon egg research turns for 1 dragon egg point.
  6. **Gypsy – End of the World:** give up armor (defense 10+) and weapon (damage 10+), replaced by T-Shirt and Fists; raises the `terror` module's level setting.
  7. **Outhouse – Expanding Gate:** sacrifice 7 turns and your life for 1 dragon egg point and +5 charm.
  8. **Jail – Vampire:** spend 2000 experience for 1 gem.
  9. **Jeweler/Armor – Dragon Sympathizers:** kill the required number of Dragon Sympathizer creatures in the forest, then report for +5 charm and 2 gems.
- The Hall of Fame gets a "Rumor Dispellers" ranking.
- A dragon kill clears the current rumor.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs above the dragoneggs base before rumors appear | 1 |
| level1–level16 | Creature ids of the 16 Dragon Sympathizer creatures (set at install) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rumors | Rumor being investigated (0 none, -1 solved this DK) | 0 |
| solved | Number of rumors solved | 0 |
| progress | Progress on the current rumor | 0 |

## Hooks
- `battle-victory`: counts Dragon Sympathizer kills for rumor 9.
- `charstats`: rumor display.
- `dragonkill`: clears the rumor.
- `footer-healer`, `footer-train`, `footer-bank`, `footer-stables`, `footer-hof`, `footer-gypsy`, `footer-outhouse`: rumor links (hof also adds the ranking).
- `footer-jail` or `footer-djail` (whichever jail is active at install), `footer-jeweler` or `footer-armor` (likewise).

## Database & files
- Install inserts 16 "Dragon Sympathizer" forest creatures (levels 1–16) into `creatures`; uninstall deletes them by id.
- Hook code in `modules/rumors/dohook/`, install in `modules/rumors/rumors_install.php`.

## Notes
- **PHP 7+:** the install uses `mysql_real_escape_string()`, removed in PHP 7, so installing fails on modern PHP. `rumors_install()` also does not return the include's result.
- Giving the weapon for rumor 6 subtracts `armordef` from attack instead of `weapondmg`, and the "cheap item" text uses an undefined variable.
- Rumor 3 text says 50% but the real chance is 60%.
- `rumors_rumor()` uses `$session` without `global`, so the sympathizer count shown is always 3.
- The jail and jeweler hooks are chosen at install time; activating those modules later needs a reinstall.
