# Weather Plus

`classic-lotgd/weatherplus.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Lightbringer
**Requires:** None
**Source:** weatherplus.zip from dragonprime-reborn.ca

## Summary
A forest special (modelled on Stonehenge) where the player finds a weather-control staff with a button. As shipped, pressing the button does nothing because of a broken op name, so the event is purely flavour unless fixed.

## Resurrection compatibility
**Not planned for conversion.** A forest gamble with buffs, permanent hitpoints or death, much like `stonehenge`, which is not planned.

## What it does
- Forest event (weight 100). The player finds a staff and can **Press the button** or **Leave it alone**.
- Intended outcomes of pressing (roll 1–22):
  - 1–2: staff vanishes, lose 1 forest turn.
  - 3: "Searing Heat" buff, both sides deal half damage for 3 rounds.
  - 4–6: "Invigorating Mist", attack x2 and defense x1.5 for 4 rounds.
  - 7–10: "Blood Rain" for 4 rounds: Vampires get attack and defense x4, everyone else x0.
  - 11–13: "Ice Wall", both sides' attack and defense x0 for 2 rounds.
  - 14–18: killed by meteors, lose 10% experience, news entry.
  - 19–20: +1 to 5 permanent max hitpoints.
  - 21–22: lose up to 5 forest turns.
- Leaving it alone: "All returns to normal".

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: chance 100.

## Database & files
None.

## Notes
- **Outcome code is unreachable:** the "Press the button" link uses `op=weatherplus`, but the outcome branch checks `op == "weatherplus2"`, so pressing falls through to the "All returns to normal" text. Both choices therefore do nothing.
- If the op name were fixed, case 1–2 subtracts a turn without checking for 0 (turns can go negative), and the death outcome (5 in 22, about 23%) is harsh for a no-cost event.
- The buffs have no `roundmsg`/`schema`; the 0x multipliers in Ice Wall and Blood Rain make the player unable to hit for those rounds.
