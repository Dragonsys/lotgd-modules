# Anti-Acronymist Movement

`classic-lotgd/antiacronym.php` · **Category:** Forest Specials · **Version:** 0.21 · **Author:** Rowne-Wuff Mastaile
**Requires:** None (uses alignment if active)
**Source:** antiacronym0.zip from dragonprime-reborn.ca

## Summary
A humorous forest event: a mob of scholars is about to launch a chat-speak (or leet-speak) user into the sky on a giant firework. The player can watch for gold, rescue him and fight the mob, or leave.

## What it does
Forest event (weight 100). The urchin is randomly an "acronymist" or a "leetist". Choices:
- **Watch the Show**: gain gold of level × (`mingold`..`maxgold`) (default 10–50 per level), -2 alignment if the alignment module is active, and a news line.
- **Save him**: fight "a Mob of Intellectual Warriors" (level = player level + 2, 60–140 + level HP, attack/defense scaled from the player's stats).
  - Win: +1 charm.
  - Lose: the player is left at 1 HP (not killed) with a news line.
- **Leave**: nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold given (multiplied by level), 0–50 | 10 |
| maxgold | Maximum gold given (multiplied by level), 20–150 | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (100).

## Database & files
None.

## Notes
- The file opens with the short tag `<?`. On servers with `short_open_tag` off the file is not parsed as PHP; change it to `<?php`.
- Typos in the fight setup (`$$userattack`, `$session['user']['atack']`) mean the mob's attack bonus is never added; unquoted array keys (`$badguy[creaturelevel]`, `$session[user][badguy]`) raise errors on PHP 8.
- On the Watch page `$movement` is undefined, so the news always says "acronym user".
- Losing the fight does not kill the player, so there is no real risk in choosing to save him.
