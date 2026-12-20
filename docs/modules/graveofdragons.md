# Grave of Dragons

`classic-lotgd/graveofdragons.php` · **Category:** Graveyard Specials · **Version:** 1.0 · **Author:** Nightwind
**Requires:** None

## Summary
A graveyard (Shades) special event: dead players find a cavern full of dragon bones that they can search for gold, gems and favor, at some risk to their soul points and favor.

## What it does
- Entry needs soul points above 0; the "Search the Cavern" option needs at least one grave fight.
- Searching rolls 1–17:
  - 1 (~6%): attacked by a beast; lose `lethality`% (default 50%) of soul points. At 0 soul points all grave fights are lost; otherwise 1 grave fight is lost.
  - 2–3 (~12%): a dark altar with gold. **Take the Gold** sets favor to 0. **Pray** gives `lethality`+10 favor (60 by default) and sets soul points to 1. Or leave.
  - 4–6 (~18%): a guide's bag with `mingold`–`maxgold` gold (50–200).
  - 7–10 (~24%): nothing.
  - 11–12 (~12%): buried treasure, 50–200 gold and `mingems`–`maxgems` gems (2–4).
  - 13–14 (~12%): you flee a flickering skull; lose 5 + 0..level favor (not below 0).
  - 15–17 (~18%): 2 gems from a skull's eye sockets.
- Searching does not itself cost a grave fight except in the beast outcome.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold found while searching | 50 |
| maxgold | Maximum gold found while searching | 200 |
| mingems | Minimum gems found while searching | 2 |
| maxgems | Maximum gems found while searching | 4 |
| lethality | Percent of soul points taken by the beast (also sets altar favor = this +10) | 50 |

## Player preferences
None.

## Hooks
- Event hook `graveyard` (chance 100).

## Database & files
None.

## Notes
- Gold found here is given to a dead player, who keeps it on resurrection.
- In the beast outcome where the player survives, `specialinc` is not cleared and no navs are added, so the player stays inside the event.
- The `lethality` setting string has a space before `range` (", range,10,100,10"); this may affect how the editor renders it.
