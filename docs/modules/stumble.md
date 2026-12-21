# Stumble

`classic-lotgd/stumble.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** Jake Taft (Zanzaras)
**Requires:** None
**Source:** Stumble Module.zip from dragonprime-reborn.ca

## Summary
A one-page forest event: the player trips, hits their head and loses a share of max hitpoints, then finds gems if they survive.

## Resurrection compatibility
**Not planned for conversion.** A one-page forest event that takes hitpoints and may give gems.

## What it does
- Forest special, chance 100, no choices.
- Damage is `stumbledamage`% of max hitpoints. If that kills the player: dead, all gold and remaining turns lost, news line posted.
- Otherwise the player gets `stumblereward` gems (0 or less gives nothing and a laughing bunny).

## Settings
| Setting | Description | Default |
|---|---|---|
| stumblereward | Number of gems a player can find | 1 |
| stumbledamage | Percentage of max HP lost on falling | 25 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- The file starts with the short open tag `<?` instead of `<?php`; it will not load on servers with `short_open_tag` off (it is off in PHP's recommended php.ini files).
- Dying also sets turns to 0, a harsher penalty than a normal forest death.
