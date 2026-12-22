# Whack a Dragon

`classic-lotgd/whackadragon.php` · **Category:** Amusement Park · **Version:** 1.11 · **Author:** Kalazaar from an idea by Amon, tweaks by DaveS
**Requires:** amusementpark, parkprizes (Amusement Park package)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A whack-a-mole style game stall on the Amusement Park midway. Players pay to swing at dragons until the game ends, win prize vouchers for the `parkprizes` stall, and compete on a high-score list.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Amusement Park game stall.

## What it does
- **Midway stall** (amusement park street 1): the stall name (`name`) is shown with its keeper (`owner`). Playing costs `gold` (default 1000) and `gems` (default 0).
- **Game**: each "Continue" is a roll of 1–60: 37 in 60 a hit (+1 point), 7 a miss, 7 a near miss, and 9 in 60 end the game (5 plain game-over misses, 2 for hitting the silver dragon Cryshalsing, 2 for hitting Rommel). Average score is about 4.
- **Score**: vouchers = score x 0.25, rounded, added to the `parkprizes` voucher pref. The personal high score is updated, and a high-score page (top `list` players, default 25) is linked from the park's Hall of Fame.
- **Random park event** (weight 50): if the player has not yet bought a park ticket, shows the ticket booth prices and a plug for the stall; otherwise "Nothing much happens".

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Stall name | Whack A Dragon |
| list | Players shown on the HoF | 25 |
| owner | Who runs the stall (female) | `b`6Ka`4l`)az`4a`6ar`b |
| gold | Gold to play | 1000 |
| gems | Gems to play | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| highscore | Player's high score | 0 |
| score | Score this round | 0 |
| rand | Has the player had the random event today | 0 |

## Hooks
- `amusementpark-street1`: stall link on the midway.
- `amusementparkhof-header`: link to the stall's high-score list.
- `newday`: re-enables the park event (chance 50) if this player triggered it.
- Event hook `amusementpark`: chance 50.

## Database & files
No tables. Reads/writes `parkprizes` (`voucher`, `entered`) and `amusementpark` (`stamped`, `parkgold`, `parkgem`) prefs/settings.

## Notes
- After the "nothing happens" event it calls `module_addeventhook("amusementpark","return 0;")`, which changes the event chance for all players, not just this one, until some player who saw it has a new day.
- `$op==httpget('op')` in the event is a comparison, not an assignment; `$op` is always empty, which happens to select the intended branch.
- `owner` is declared as an `int` setting but holds a coloured name string.
