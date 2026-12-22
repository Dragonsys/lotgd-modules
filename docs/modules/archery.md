# Archery

`classic-lotgd/archery.php` · **Category:** Amusement Park · **Version:** 1.12 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark, parkprizes (Amusement Park package)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
An archery stall on the Amusement Park's Midway: pay to shoot arrows until the game ends, earn prize vouchers from the score, and compete on a high-score list. Also adds a "peek through the fence" park event.

## Resurrection compatibility
**Not planned for conversion.** The archery stall stays unconverted.

## What it does
- **Midway**: nav to the stall (name `name`, run by `owner`). Playing costs `gold` gold (default 100) and `gems` gems (default 0).
- **Game**: each "Continue" shoots one arrow, rolled 1–60:
  - +1 point (7/60), +2 (8/60), +3 (15/60), +5 bullseye (7/60), miss or near miss (14/60) – keep shooting;
  - game over (9/60): empty quiver, hitting the stall owner, or hitting a "Stang".
- **Score**: vouchers for the parkprizes stall = round(score × 0.1). The personal high score is updated on the next play or HoF view.
- **Hall of Fame**: top `list` (default 25) high scores, also linked from the park's Hall of Fame.
- **Park event "Peek"** (amusementpark event, weight 50): a hole in a fence; peeking gives 4 in 10 lose `hp` × current HP (default 14%), 3 in 10 a 15-round ×1.1 defense buff, 3 in 10 lose `charm` charm (default 2). If the player has no park ticket the event instead shows the ticket booth.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Stall name | Archery |
| list | How many on HoF | 25 |
| owner | Who runs the stall | Quinne Wolfe (coloured) |
| hp | Hitpoint multiplier lost by the peek event (0.02–0.48) | 0.14 |
| charm | Charm lost by the peek event | 2 |
| gold | Gold to play | 100 |
| gems | Gems to play | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| highscore | Player's high score | 0 |
| score | Score this round | 0 |
| peek | Has player had a chance to peek today? | No |

## Hooks
- `amusementpark-street1`: stall nav.
- `amusementparkhof-header`: HoF nav.
- `newday`: re-enables the peek event.
- Event hook `amusementpark` (50).

## Database & files
No tables. HoF reads `module_userprefs` joined to `accounts`. Writes the `voucher` pref of parkprizes.

## Notes
- After one player sees the peek event, the module re-registers its event hook with chance 0, which disables the event **for every player** until that player's next new day re-enables it.
- `$op==httpget('op')` in the event is a typo (comparison instead of assignment), so the event always takes the "peek" branch once inside the park.
- Charm can go negative from the peek event.
