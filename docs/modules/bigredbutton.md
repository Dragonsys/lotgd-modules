# Big Red Button

`classic-lotgd/bigredbutton.php` · **Category:** Joke · **Version:** 0.1 · **Author:** dying
**Requires:** None
**Source:** bigredbutton.zip from dragonprime-reborn.ca

## Summary
A joke module that takes over every village and forest page with a single "SLAY DRAGON" button. While active, players cannot play the game. Do not enable on a live server except as a deliberate prank.

## Resurrection compatibility
**Not planned for conversion.** A one-day gag with no gameplay that also blocks play.

## What it does
- On every village and forest page it prints "OMGWTFBBQ, its teh GREEN DRAGON!!", blocks all navs, adds a "SLAY DRAGON" nav and ends the page early.
- The button leads to a "You have slain the dragon! YOUR WINNER!" page with a single link back to `village.php`, which shows the button again. Nothing in the game changes.

## Settings
None.

## Player preferences
None.

## Hooks
- `village`, `forest`: replace the page with the button.

## Database & files
None.

## Notes
- Players are stuck in the loop until the module is deactivated.
