# The Strange Rock

`classic-lotgd/rock.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Lurch
**Requires:** None
**Source:** rock.zip from dragonprime-reborn.ca

## Summary
A small forest event: the player trips over a rock that may hold gold or bounce back and cost charm.

## What it does
Forest event, weight 100. One of four:
1. Gold inside: level x 15 gold.
2. The rock bounces off a tree into your head: -1 charm and a news line.
3. You leave it (nothing).
4. Nothing beyond the intro text.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: weight 100.

## Database & files
None.

## Notes
- Calls `page_header()` inside the event, which the forest page has already done.
- The `debuglog` call passes a `%s` format and the amount as a target id, so the log text is not filled in.
