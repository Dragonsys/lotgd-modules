# Dycedarg's Academy

`classic-lotgd/academy.php` · **Category:** Village · **Version:** 1.31 · **Author:** Chris Vorndran (idea by Michael Caternolo, changes by Aelia)
**Requires:** None
**Source:** academy.zip from dragonprime-reborn.ca

## Summary
A village academy where players buy a Squire companion with gems. The Squire fights alongside them every battle and slowly levels up, advancing to Knight and then Warlord. In exchange, forest creatures get stronger and give less experience while the Squire is alive.

## What it does
- **Village nav** "Dycedarg's Academy" (fight nav section) in `academyloc`.
- **Indoctrinate a Squire:** costs `cost` gems (default 10). A random name from `names` is assigned, accuracy starts at 65% and the stats/bio display prefs are turned on.
- **Training Hall** (while a Squire is owned):
  - Rename for `re` gold (default 1000). The new name is typed into a form.
  - Revive a dead Squire for `favor` favor and/or `gold-revive` gold (defaults 25 and 500; set either to 0 to disable it).
  - Level up when `lsl` (player levels gained since the last Squire level) has reached `level` (default 5) and the Squire is below `max`.
  - Advance class when the Squire's level equals the cap for its class (`knight` = 10 for Squire→Knight, `warlord` = 20 for Knight→Warlord). The level resets to 0 on advancing.
  - Train accuracy once per day while accuracy < `miss` (default 85): 75% chance of +1%.
- **Dismiss:** returns half the gem cost (rounded) and resets the Squire.
- **In battle:** the Squire is added as a permanent minion buff hitting the enemy for min–max damage. Damage is `mindmg`/`maxdmg` plus the Squire's level (boosted by `boost-knight`/`boost-warlord` for higher classes), scaled by `div`%. A Warlord attacks twice. If a 1–100 roll exceeds the Squire's accuracy, that battle uses the weaker range 0–`maxdmg`. PvP and training fights are excluded unless `pvp`/`training` are on.
- **Creature penalty:** while a live Squire is owned, every creature encounter has attack, defense and health multiplied by 1.05 (Squire) or by `boost-knight`/`boost-warlord`, and creature experience cut by `exp`% (default 5%).
- **New day:** chance of Squire level × 5% to get "<name>'s Melody" (+10% attack and defense for 5–30 rounds). Accuracy training resets.
- **Death:** if the player is found dead in the Shades, graveyard or news (except Battle Arena), the Squire is marked dead.
- **Level/DK progress:** each level-up (training victory) and each dragon kill raises `lsl` by 1, up to `level`.
- **Hall of Fame:** "Strongest Squires" page (if `hof` is on), sorted by class, level and accuracy, 25 per page.
- **Bio and stats:** optional Squire name/level/accuracy in the bio and a Squire info block in the character stats.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Gem cost to indoctrinate a Squire | 10 |
| re | Gold to rename the Squire | 1000 |
| favor | Favor to revive a fallen Squire | 25 |
| gold-revive | Gold to revive a fallen Squire | 500 |
| level | Player levels needed per Squire level (1–15) | 5 |
| knight | Level at which the Squire becomes a Knight | 10 |
| warlord | Level at which the Knight becomes a Warlord | 20 |
| max | Max level of a Warlord | 50 |
| exp | % of creature experience given to the Squire (removed from the player) | 5 |
| pvp | Squire works in PvP | No |
| training | Squire works in master training | No |
| hof | Show a HoF page | Yes |
| academyloc | Location of the academy | capital village |
| names | Comma-separated Squire names | Sirius Menitiroso,Galahad Gallant,Tim Jones,John Smith,Brogarh Romthor |
| div | Damage scale in percent (100 = no reduction) | 50 |
| miss | Max accuracy (%) | 85 |
| mindmg | Base minimum damage | 1 |
| is-dmg | Minimum damage is always 0 | No |
| maxdmg | Base maximum damage | 3 |
| boost-knight | Attack boost (%) for a Knight | 115 |
| boost-warlord | Attack boost (%) for a Warlord | 115 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showstats | Show Squire stats in the stat bar | 0 |
| user_bio | Show the Squire in the bio | 0 |
| active | Has a Squire | 0 |
| dead | Squire is dead | 0 |
| name | Squire's name | (empty) |
| lsl | Player levels since the Squire last levelled | 0 |
| level | Squire level | 0 |
| acc | Accuracy (%) | 65 |
| tacc | Trained accuracy today | 0 |
| class | 0 Squire, 1 Knight, 2 Warlord | 0 |

## Hooks
- `creatureencounter`: buffs creatures and cuts their experience.
- `newday`: Melody buff chance, resets accuracy training.
- `footer-hof`: HoF link.
- `battle`: adds the Squire minion buff.
- `battle-victory`: strips the Squire buff.
- `training-victory`, `dragonkill`: Squire progress.
- `village`: academy nav.
- `changesetting`: follows village renames.
- `charstats`: Squire info block.
- `shades`, `graveyard`, `footer-news`: marks the Squire dead if the player died; strips the buff.
- `biostat`: Squire info in the bio.

## Database & files
- No tables. Page code is in `modules/academy/case_*.php` (one file per `op`) and `modules/academy/dohook.php`.
- `modules/academy/academy/` holds an identical duplicate of those files from the archive.

## Notes
- **Name pick bug:** `e_rand(1,count($names))` indexes a 0-based array, so the first name is never chosen and the top roll gives "Useless Soldier".
- The charstats "Train Accuracy" line compares the translated word "Accuracy" with the `miss` setting instead of the accuracy value.
- The HoF highlight compares Squire names with the player's name, so the current player's row is never highlighted.
- Rename stores the typed name as given (no length limit). Output goes through the colour-code parser, so HTML is escaped.
- `academy_run` builds the include path from `op` (`case_$op.php`). This is safe only because of forced navigation.
