# Tourney Lock Module

`classic-lotgd/tourneylock.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Shannon Brown
**Requires:** None
**Source:** tourneylock.zip from dragonprime-reborn.ca

## Summary
Runs a whole server as a timed race: players can level up before the start date but the dragon is hidden until then; at the first dragon kill everyone is evened out, slow starters get catch-up buttons, and when the set number of days is over everyone is sent to the Shades.

## What it does
- **Before the start** (`begin` date): the dragon is hidden in the forest, stables and Petra's tattoo shop are blocked, and the new-day message explains the rules.
- **Start**: the `newday-runonce` that falls within 10 minutes of the start time turns the tourney on and sets day 1; each later server new day increments `presentday`.
- **During** (day 1 to `tourneylength`, default 10):
  - Players with 0 dragon kills still have stables/tattoos blocked. When out of forest fights they get a **Rejuveminate** link in the village: +10 forest fights and they may challenge their master again.
  - Dead players with 0 dragon kills and no torments left get **Magically Gain Torments** in the Shades: favor raised to at least 10 and +10 torments (unless favor is above 100). Haunting is blocked for them.
  - After the first dragon kill, the next village visit resets gems to 5, charm to 0 and max HP to level × 10 plus 5 per HP dragon point (once, tracked by `alreadyset`).
- **After the end**: every new day kills the player (no favor, no torments) so they stay in the Shades, except account id 1. A Hall of Fame link is added in the Shades, and the new-day message shows `endtext`.
- The Lodge shows a warning that donation purchases only count for this tournament.
- The readme warns that admins must block any other module whose benefits survive a dragon kill; only tattoos and mounts are handled.

## Settings
| Setting | Description | Default |
|---|---|---|
| begin | Start date (mm-dd-yyyy) | 06-17-2005 |
| dateinwords | Start date in words | June 17 |
| tourneylength | Days it stays open | 10 |
| tourneyon | Is tourney running | 0 |
| presentday | Current tourney day (0 = not started) | 0 |
| endtext | Text to display at the end | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| alreadyset | Gems/charm/HP already reset after first DK | 0 |

## Hooks
- `newday` – rules message; kills players after the end.
- `newday-runonce` – starts the tourney and counts days.
- `village` – Rejuveminate link, blocks stables/tattoos, post-DK reset.
- `forest` – hides the dragon until the start.
- `shades` – torments link and Hall of Fame link.
- `header-graveyard` – blocks haunting for 0-DK players.
- `lodge` – donation warning.

## Database & files
None. `modules/tourneylock/README.TXT` repeats the warnings in the source.

## Notes
- `blocknav("gardens.php")` runs at the top of every hook, so the Gardens are blocked for the whole life of the module, not just during the tourney.
- `tourneylock_run()` never reads `op` (undefined variable), so a dead player with 0 forest fights who clicks the torments link gets 10 forest fights instead of torments. The run page also does not re-check that the tourney is on.
- Uses `each()` (removed in PHP 8) in the post-DK reset.
- If no server new day happens within 10 minutes of the start time, the start is detected late by the "in progress" branch.
- Leftover `debug()` lines in the reset.
