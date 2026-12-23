# Player Games

`classic-lotgd/playergames.php` · **Category:** Games · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (needs at least one game module such as madmax, uno or wordpython)
**Source:** playergames.zip from dragonprime-reborn.ca

## Summary
A "Gameparlor" framework for turn-based multiplayer games between players. It provides the parlor, game tables, invitations and turn handling; the actual games are separate modules that register through the `parlorgames` hook. Several helper files use short open tags and will not run on a default PHP setup.

## Resurrection compatibility
**Not planned for conversion.** A parlor framework for turn-based player games, and its three games are thin minigames, so the whole set stays unconverted.

## What it does
- **Village nav** "<owner>'s Gameparlor" (market section), in all villages or only in `location`.
- **Main hall**: lists the available games with their fee (`generalcost` + the game's own `fee`) and min/max players; shows free tables (`maxgames`).
- **Open a game**: set a game name, search for and invite players (kick them again from the list), then start once enough players are invited. Invited players get a mail; the host is sent to the game module.
- **List current games / last closed games** (50 each): game type, name, host, players, start date, whose turn it is. "Play your turn" for the player whose turn it is; "End forcefully" for the host.
- Helpers for game modules: turn order (`nextplayer`, `nextturn` with mail), game data storage (serialized in the table), ending games.
- Games older than `expiration` days are meant to be closed automatically when the list is viewed (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| showinall | Show in all villages | 1 |
| location | Parlor village (if not in all) | capital |
| owner | Owner's name | Cheeky |
| genderowner | Owner is female | 1 |
| generalcost | General game fee | 50 |
| maxgames | Maximum open games (0 = unlimited) | 10 |
| expiration | Days until games are closed (0 = never) | 30 |

## Player preferences
None.

## Hooks
- `village`: parlor nav. Calls the `parlorgames` hook to collect available games.

## Database & files
Creates table `playergames` (number, playerone, playeronename, players, nextturn, module, gamename, gamedata, startdate, enddate); not dropped on uninstall. Helper files in `modules/playergames/`: `func.php` (framework functions), `opengame.php` (game setup), `searchplayer.php` (player search), `madmax_func.php` (helpers for the madmax dice game).

## Notes
- `func.php`, `opengame.php`, `searchplayer.php` and `madmax_func.php` start with `<?` instead of `<?php`; with `short_open_tag` off the code is printed as text and functions are undefined.
- **Security - SQL injection:** `searchplayer()` puts POST `whom` unescaped into `name LIKE '%...%'`.
- `each()` is used throughout (removed in PHP 8).
- Starting a game only charges the game's `fee`; the advertised `generalcost` is never taken, and `maxgames` is not re-checked at start.
- Auto-expiry never works: `playergames_clearup()` uses an undefined `$expirationdays`, so the cutoff date is invalid.
- The owner title reads setting `ownergender`, but the setting is `genderowner`.
- Player id lists from the URL are put into SQL unquoted (`acctid=$val`); they come from offered links only.
