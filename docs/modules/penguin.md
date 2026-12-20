# Penguin Overlord

`classic-lotgd/penguin.php` · **Category:** Forest · **Version:** 1.02 · **Author:** Chris Vorndran
**Requires:** None
**Source:** penguin.zip from dragonprime-reborn.ca

## Summary
A once-per-dragon-kill forest boss: the player visits a penguin city and fights the radioactive Penguin Overlord, whose stats scale from the player's own. Winners get experience, gold and gems, a kill count, a statue in the village and a Hall of Fame entry.

## What it does
- **Forest nav** "Seek out the Penguin" for players at or above `minlevel` (default 7) and `mindk` dragon kills, until they have won once this dragon kill.
- Story pages with the mayor, then the fight. The Penguin's stats: HP = max HP x `hpflux` (1.25), attack x `atkflux` (1.1), defense x `defflux` (1.1), level = player level. Specialties usable if `allowspecial`.
- **Win**: experience + `exp-win` x current experience (15%), gold = min(7, length of name)^2.5 + 1-100 (about 130-230 since names with color codes are almost always 7+ characters), gems = player level; kill count +1; becomes the "latest Penguin Killer"; news.
- **Loss**: player dies, loses all gold; news.
- **Village description** in `scity`: a statue of the latest killer (MightyE if nobody yet). Optionally shown on the login page too.
- Bio shows Penguin Kills; Hall of Fame "Penguin Kills" ranking.
- Dragon kill resets the "already won" flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| lastpenk | Latest Penguin Killer (acctid) | 0 |
| pp | HoF entries per page | 25 |
| login-disp | Show latest killer on the login page | 0 |
| scity | City with the statue | capital |
| minlevel | Minimum level | 7 |
| mindk | Minimum dragon kills | 0 |
| allowspecial | Allow specialties in the fight | 1 |
| city | Name of the penguin city | Pengington |
| mayor-name | Mayor's name | Lamington |
| weap | Penguin's weapon | Finger Ray |
| hpflux / atkflux / defflux | Stat multipliers | 1.25 / 1.1 / 1.1 |
| exp-win | Experience fraction gained on win | 0.15 |
| exp-lose | Experience fraction lost on defeat | 0.1 |
| earn-gold / earn-gems | Reward gold / gems | 1 / 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| faw | Won against the Penguin this DK | 0 |
| penk | Penguin kills | 0 |

## Hooks
- `forest`: nav. `dragonkilltext`: resets `faw`. `biostat`, `village-desc`, `footer-hof`, `index`.

## Database & files
No tables.

## Notes
- The defeat code reads `exp-loss`, but the setting is named `exp-lose`, so no experience is lost on defeat.
- HoF page navs loop to the rows on the current page instead of the total, so extra pages are not reachable.
- The HoF op calls `page_header` twice.
