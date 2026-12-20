# Turn cap for dragonkillers

`classic-lotgd/turnscap.php` · **Category:** General · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** None
**Source:** turnscap0.zip from dragonprime-reborn.ca

## Summary
Caps the number of forest turns a player can have at the start of a new day. Useful on servers where buffs, mounts and other modules stack up very large turn counts.

## What it does
- On every new day, if the player has more than `cap` turns (default 100), turns are cut down to `cap`.
- The player sees a message saying that `who` (default "The Gods") wants them to spend more time helping in the village.
- Nothing happens to players at or below the cap. Turns gained later in the day are not capped.

## Settings
| Setting | Description | Default |
|---|---|---|
| cap | What is the cap? | 100 |
| who | Who is imposing the cap? | The Gods |

## Player preferences
None.

## Hooks
- `newday`: trims `turns` to the cap and prints the message.

## Database & files
None.

## Notes
- The file opens with the short tag `<?` instead of `<?php`, so it only loads when PHP's `short_open_tag` is enabled. Otherwise its source is printed as text and its functions are missing.
- Modules that add turns in their own `newday` hook after this one runs are not affected by the cap.
