# Mystischer See (Mystic Lake)

`classic-lotgd/mysticsea.php` · **Category:** Forest Specials · **Version:** 1.05 · **Author:** Arvex
**Requires:** None
**Source:** mysticsea.zip from dragonprime-reborn.ca

## Summary
A German-language forest event: the player finds a mysterious lake and can swim, skip a stone, or look at the weeping willows, each with random rewards or penalties. Swimming can drown the player.

## What it does
- Forest event, weight 100. Text is German (Latin-1 encoded).
- **Swim** (1-10): 1-6 +2 charm; 7 +1 gem; 8-10 drown: dead, 0 turns, -5% experience, news entry, link to the news.
- **Skip a stone**: 1-5 +1 forest fight; 6 +5% experience (flat 45 if experience <= 100); 7-10 -1 forest fight (if any left).
- **Look at the willows**: 1-5 a branch hits you: HP set to 1, or -2 charm if HP <= 10; 6-9 gold found (see Notes); 10 +1 gem.
- **Do nothing**: leave.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100.

## Database & files
Outcome files in `modules/arvex/mysticsea/` (`mysticsea_schwimm.php`, `_stein.php`, `_trauer.php`, `_nichts.php`). Version history (German) in `modules/mysticsea/arvex/mysticsea/mysticsea_versionhistory.txt`.

## Notes
- Willow gold bug: with more than 75 gold the text says you found 25% of your gold, but the code adds `gold * 1.25`, so gold on hand becomes 2.25x. With 75 or less it adds level x 75. This is a 40% chance per willow visit and is easily abused.
- Drowning is a 30% chance on every swim.
- `runevent` returns an undefined `$args`.
