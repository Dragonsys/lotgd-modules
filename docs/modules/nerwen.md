# Nerwen's House

`classic-lotgd/nerwen.php` · **Category:** Alley · **Version:** 1.1 · **Author:** Spider
**Requires:** darkalley (checked at install, no version)
**Source:** darkalley.zip from dragonprime-reborn.ca

## Summary
An elven fortune teller in the Dark Alley. Players offer any amount of gold; the bigger the offer, the better the range of possible fortunes, which change HP, gold, bank gold, gems, charm, turns or drunkenness.

## Resurrection compatibility
**Not planned for conversion.** A small fortune teller in the Dark Alley (`darkalley`), which is not planned.

## What it does
- "Nerwen's House" under "Shady Houses" in the Dark Alley. The player types a gold offer.
- Offers above the player's gold are refused. Otherwise the gold is taken and a fortune is rolled from `e_rand(min, max)` where max = offer/50 (rounded, capped at 15) and, for offers above about 800 gold, min rises (up to 14), so large offers only roll the good results.
- Fortunes: 1 HP set to 1, -100 gold, -1 charm, -1 gem; 2 -2 turns; 3 and 11 +1 charm; 4 -500 bank gold; 5 -1 gem; 7 +1000 bank gold; 8 +2 turns; 9 +1 gem; 10 +200 HP; 12 lose half max HP; 13 drunkenness 80; 14 +50 HP; 15 +10 HP, +100 gold, +1 charm, +1 gem; 6 and others nothing.
- No daily limit.

## Settings
None.

## Player preferences
None.

## Hooks
- `darkalley`: nav link.

## Database & files
None.

## Notes
- Offers of 0 or under 50 print a refusal, but because the refusal is a separate `if` the code still takes the gold and rolls a fortune (under 50 always gives fortune 1, the worst one).
- Fortune 4 can push bank gold negative. Fortune 10 can raise HP far above max.
- `case 20` is unreachable (max is 15).
- Install fails unless `darkalley` is installed.
