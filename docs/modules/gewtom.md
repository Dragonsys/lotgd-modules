# Get even with the old man

`classic-lotgd/gewtom.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Damien
**Requires:** game_dice and darkhorse (checked at install, not in `requires`)
**Source:** gewtom.zip from dragonprime-reborn.ca

## Summary
A forest event tied to the Dark Horse Tavern's dice game: players who have gambled may catch the old man with cheating gear and beat him to recover part of their dice losses, or wrongly accuse him and be shut out of his games for the day.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this event.

## What it does
- **Loss tracking**: while the player plays `game_dice` (keep with a bet), their gold before and after is compared and losses are added to `losses`.
- **Forest event** (chance 100):
  - Never played dice: the player sees the old man resting and gains +1 charm (40%) or +1 forest turn (60%).
  - Has played: the old man bumps into them carrying marked cards. **Examine his stuff**:
    - 40%: more cheating gear found; **Give him a lesson** returns 1–50% of the recorded `losses` as gold, resets `losses`, and marks him beaten for the day.
    - 60%: nothing found; the old man is insulted (`hasaccused`). The player may try to bribe him.
  - Met again the same day after a beating: he hands over 1–100 gold and runs.
  - Met again after an accusation: option to bribe him.
- **Bribe** (`bribecost`, default 200 gold): 40% chance he accepts. If accepted but the player cannot pay, he takes all their gold. If accepted and paid, the accusation is cleared. 60% he refuses.
- While beaten or accused, the old man's games in the Dark Horse Tavern are blocked with a message.
- Beaten/accused flags reset at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| bribecost | Price of the bribe | 200 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasbeaten | Player has beaten the old man (today) | No |
| hasaccused | Player has accused the old man (today) | No |
| hasplayed | Player has played the dice game | No |
| losses | Gold lost to the old man | 0 |
| lastlose | Gold lost last time | 0 |

## Hooks
- `header-forest`, `footer-forest`: redirect the Dark Horse `op=oldman` page to a refusal while beaten/accused.
- `header-runmodule`, `footer-runmodule`: track `game_dice` losses.
- `newday`: clears beaten/accused.
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The install check uses `and`, so it only refuses to install when *both* game_dice and darkhorse are missing.
- `gewtom_runevent()` calls `page_header()` and `page_footer()` itself inside a forest event, which is unusual and can produce duplicate page output.
- Players who never gamble get a free +1 charm or +1 turn every time the event fires (chance 100).
- `hasplayed` never resets, and once a beating has returned losses, `losses` is 0 so later beatings return nothing until more is lost.
- The recovered gold is added unrounded (fractional gold).
