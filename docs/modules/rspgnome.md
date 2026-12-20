# The RSP gnome

`classic-lotgd/rspgnome.php` · **Category:** Forest Specials · **Version:** 0.9 · **Author:** Markus Wienhoefer
**Requires:** None

## Summary
A forest special event where a three-armed gnome challenges the player to rock-paper-scissors for gold. Small, self-contained gold win/loss event.

## What it does
- Appears as a forest special event. The player can talk to the gnome or leave ("Better not").
- After talking, the player can play or flee. Playing starts a best-of-three style match: the first side to reach 2 points wins; ties score nothing.
- Each round the player picks Rock, Paper or Scissors; the gnome picks uniformly at random (`e_rand(1,3)`), so it is a fair game.
- Win: the player receives `e_rand(1,3) * level * 10` gold.
- Loss: the gnome takes `e_rand(1,3) * level * 10` gold, capped at the gold on hand; a player with no gold loses nothing.
- No daily limit beyond the normal forest event chance.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playerpoints | Player's score in the current match | 0 |
| gnomepoints | Gnome's score in the current match | 0 |

Both are reset to 0 at the start of each game and when a game ends.

## Hooks
- `forest` (event hook, chance 100): the gnome encounter.

## Database & files
None.

## Notes
- Win and loss amounts are logged with `debuglog`.
- `rspgnome_dohook` and `rspgnome_run` are empty.
- If the player leaves mid-match (e.g. timeout), the points prefs persist until the next "Play his game", which resets them.
