# Mieser kleiner Heckenschütze ("Nasty little sniper")

`classic-lotgd/tell.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Landfloh
**Requires:** None
**Source:** tell.zip from dragonprime-reborn.ca

## Summary
A German-language forest event parodying William Tell: the player may walk through a sunken lane and is either shot by a crossbow bolt, finds gold, or finds a gem. Contains a large gold-doubling bug.

## Resurrection compatibility
**Not planned for conversion.** A German-language joke forest event with a small gold or gem reward or a shot.

## What it does
- Forest special, chance 100. The player chooses to go through the "hohle Gasse" (sunken lane) or not.
- Going through (roll 1–10):
  - 1–5: shot by Tell; hitpoints set to 1.
  - 6–9: find a dropped purse. With no gold on hand: level x 30 gold. Otherwise the text says 15% of your gold, but the code adds 115% (see Notes).
  - 10: find 1 gem.
- Declining: nothing happens.
- Plays `media/win.mid` via an `<embed>` tag on the first page (file not included).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None. References `media/win.mid`, which is not in the archive.

## Notes
- **Gold exploit:** `gold = gold + round(gold * 1.15)` more than doubles the gold on hand, on a 40% chance per trigger, with no daily limit. Players carrying large amounts of gold can multiply it quickly. The intended line was probably `gold += round(gold * 0.15)`.
- Calls `page_header()` inside the event and returns an undefined `$args`.
- All text is in German.
