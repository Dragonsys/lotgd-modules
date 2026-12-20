# Abandoned Castle Maze

`classic-lotgd/abandoncastle.php` · **Category:** PQcomp · **Version:** 2.13 · **Author:** Lonny Luberts (original 0.9.8 conversion by Frederic Hutow, spelling fixes by DaveS)
**Requires:** None
**Source:** abandoncastle.zip from dragonprime-reborn.ca

## Summary
Meant to be a dangerous maze dungeon reached from the village or a forest event. The copy in this repo does not have the maze game itself: entering the castle only prints a list of maze numbers. Do not enable it as it is.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: the maze is missing, so it is only a stub.

## What it does
- **Way in:** either a village nav "Abandoned Castle" (under the tavern nav heading, only in the `castleloc` village) when `forestvil` is No, or a forest event when `forestvil` is Yes. The event describes finding a path to the castle, adds a news line, and offers "Enter the Castle" / "Back to the Forest".
- **Entry requirement:** the `dkenter` setting (default 9 DKs) is declared but never checked.
- **Inside the castle:** `modules/lib/abandoncastle.php` runs only when no `op`/`loc` is given. It loops over maze layouts 1–44, prints "Maze N:" for each and saves the last one to the `maze` pref. Players with the `super` pref also see a picture of each maze built from the tile GIFs. Then it offers "Continue" (forest) and the village link. There is no movement, no encounter and no exit logic.
- **Fights:** `abandoncastle_fight()` defines Disembodied Spectre, Angry Spectre, Bat, Huge Rat and Minotaur fights scaled to the player (win: 50–250 gold and level × 37–99 experience; lose: death plus a news line). Nothing in the module calls this function.
- **Install:** the readme says to copy the maze images into the game's main `images/` folder, not the modules folder. They are in `modules/abandoncastle/images/` (amaze.gif … zmaze.gif, mazeflash.gif, mblack/mcyan/mgreen/mred.gif).

## Settings
| Setting | Description | Default |
|---|---|---|
| castleloc | Where the Abandoned Castle appears | game's capital village |
| dkenter | Minimum dragon kills to enter (not enforced) | 9 |
| forestvil | Yes = forest event, No = village nav | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| wasfound | Player found the castle (never set by the code) | 0 |
| maze | Current maze layout (comma-separated tiles) | (empty) |
| mazeturn | Maze return position | 0 |
| pqtemp | Temporary information (view only) | (empty) |
| enteredtoday | Entered the castle today | 0 |
| super | Superuser features (show maze maps) | 0 |

## Hooks
- `newday`: resets `enteredtoday`.
- `village`: adds the castle nav when `forestvil` is No and the player is in `castleloc`.
- Event hook `forest` (chance 100): offers the castle path when `forestvil` is Yes and `wasfound` is not set; otherwise it redirects to `forest.php?op=search`.

## Database & files
- No tables. The run code is in `modules/lib/abandoncastle.php` (an identical copy is in `modules/abandoncastle/lib/`).
- Images: `modules/abandoncastle/images/*.gif`, to go in the game's `images/` folder. Readme: `modules/abandoncastle/readme.txt`.

## Notes
- The bundled `lib/abandoncastle.php` looks like a maze-preview script, not the real maze. With no maze code, the module is not usable.
- The event hook always returns 100. In village mode the event still fires and just redirects to another forest search, which uses up event rolls.
- `wasfound` is never set to 1, so in forest mode the event keeps firing.
- The maze arrays are written with bare letters (`array(j,d,d,...)`). These are undefined constants: a warning flood on PHP 7 and a fatal error on PHP 8. `implode($maze, ",")` uses the old argument order, which is also removed in PHP 8.
- The loop runs `$j<45`, so maze 45 is never used.
