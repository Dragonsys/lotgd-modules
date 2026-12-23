# Word Python

`classic-lotgd/wordpython.php` · **Category:** Games · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** playergames 1.0
**Source:** playergames.zip from dragonprime-reborn.ca

## Summary
A turn-based storytelling game for the `playergames` parlor: players take turns adding one sentence each to a shared story. It also serves as the example game for writing other playergames modules.

## Resurrection compatibility
**Not planned for conversion.** A shared-story minigame for the `playergames` parlor, which is not planned, and it is mostly an example for writing parlor games.

## What it does
- Registers itself in the parlor game list ("Word Python - The friendly storytelling"). Creating, joining, fees and turn order are handled by `playergames`.
- **New game**: the starting player (patron) writes the opening sentence (up to `length` characters, default 200).
- **Resume** (on the player's turn): shows the story so far and a box for the next sentence; submitting passes the turn on. A player can also **End this python**, which appends "X has ended the python" and closes the game.
- **View**: read the story so far.

## Settings
| Setting | Description | Default |
|---|---|---|
| fee | Fee for this game | 50 |
| maxplayers | Maximum players (server performance) | 10 |
| minplayers | Minimum players | 2 |
| gamename | Name shown in the parlor | Word Python |
| length | Maximum sentence length | 200 |

## Player preferences
None.

## Hooks
- `parlorgames`: adds the game to the parlor list.

## Database & files
No own tables; game data is stored through `modules/playergames/func.php` (`getdata`, `setdata`, `nextturn`, `endgame`).

## Notes
- The sentence length is only limited by the input's `maxlength`; the server does not check the POSTed length. Sentences are shown with `output_notl`, so players can use colour codes.
- Uses `each()`, removed in PHP 8.
