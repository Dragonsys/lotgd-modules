# Clatter - Flash Version

`improbable-island/modules/clatterflash.php` · **Category:** Req Gambling · **Version:** 2010-05-26 · **Author:** Dan Hall
**Requires:** None declared (shares state with `clatter`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished Flash-animated version of the Clatter gambling machine. It has no link into the game and Flash no longer runs in browsers, so it is of historical interest only.

## What it does
- No hooks: the only entry point was a "Play Flash version" link in `clatter`, which is commented out there.
- **Play:** takes 20 gold, simulates coins on a 40-position board (bonus switches at positions 15/19, 30 and 34/39; payout positions 36 and 37 pay 20 gold each), and passes the sequence of events to `modules/clatter/clatterflash.swf` as Flash variables.
- Reads and writes the `lit` pref of the `clatter` module, not its own.
- Offers links back to itself, to the text version (`clatter`) and to the inn.

## Settings
| Setting | Description | Default |
|---|---|---|
| played | Total coins played (never updated) | 0 |
| won | Total coins won (never updated) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lit | Player's lights array (unused; the `clatter` pref is used) | array() |

## Hooks
None.

## Database & files
- `modules/clatter/clatterflash.swf` (in the `clatter` module's folder), embedded with an `<object>`/`<embed>` tag.

## Notes
- The board definition for positions 34–39 is marked "put these in later" and points to position 0, so the simulation is incomplete.
- No text result is shown to the player; winnings are only visible in the Flash movie and the gold total.
- Flash Player reached end of life in 2020; the movie will not play in current browsers.
- About 150 lines of the old text simulation are left commented out.
