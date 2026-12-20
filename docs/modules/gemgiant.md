# Gem Giant

`classic-lotgd/gemgiant.php` · **Category:** Forest Specials · **Version:** 1.11 · **Author:** Jake Taft (Zanzaras)
**Requires:** None
**Source:** GemGiant Module.zip from dragonprime-reborn.ca

## Summary
A forest event where a giant mugs the player, taking a percentage of their gems (and optionally gold) and some turns. Players of a giant race get a different version: either a robbery or a long chat with an old friend.

## What it does
- Forest special event (chance 100). No choices; the outcome is applied immediately and a news line is posted.
- **Non-giant players**: shaken upside down. They lose `gemslost`% of their gems (default 50%), `goldlost`% of their gold (default 50%, only if `gianttakesgold`), and `turnslost` turns (default 1).
- **Giant players** (race "Storm Giant" or "Giant"):
  - If `meangiant` is on: mugged by a rival giant, same losses as above.
  - If `meangiant` is off: an old school friend talks for hours; they lose `turnslost` turns only.
- Gold, gems and turns are not taken below 0 (except in the friendly case).

## Settings
| Setting | Description | Default |
|---|---|---|
| meangiant | Does the Gem Giant attack other giants | Yes |
| gianttakesgold | Will the Gem Giant take the player's gold | Yes |
| goldlost | Percentage of gold lost (10–100) | 50 |
| gemslost | Percentage of gems lost (10–100) | 50 |
| turnslost | Turns lost gathering equipment (also turns a giant loses chatting) | 1 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The file starts with the short open tag `<?`; it will not load where `short_open_tag` is off.
- For a giant player with `meangiant` on and `gianttakesgold` off, the text reports lost gems and turns but nothing is actually subtracted.
- In the friendly-giant branch turns can go negative (no clamp).
- Losing half of all gems with no counterplay is harsh; consider lowering `gemslost`.
