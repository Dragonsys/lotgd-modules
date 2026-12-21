# Grassy Field

`classic-lotgd/grassyfield.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Sean McKillion, modified by Eric Stevens & JT Traub
**Requires:** None

## Summary
A core forest event: a peaceful field where the player is fully healed and, if they have a mount, the mount's buff is recharged at the cost of a forest fight. Includes a small chat area.

## Resurrection compatibility
**Not planned for conversion.** It only heals the player and recharges a mount buff, and it can take forest fights below zero.

## What it does
- **With a mount:** shows the mount's `recharge` or `partrecharge` message (or a default), re-applies the full mount buff, heals to full, sobers the player up (`soberup` hook, factor 0.8), and costs 1 forest fight.
- **Without a mount:** heals to full at no cost.
- Effects apply once per visit; reloading shows "you relax a while" instead (tracked in `specialmisc`).
- Shows a commentary section "grassyfield" ("Talk with the others lounging here").
- Event chance: 40, or 100 if the player has a mount whose current buff rounds are above half of its maximum.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance from `grassyfield_percent()`: 40 or 100 as above).
- Calls `modulehook("soberup")`.

## Database & files
None. Uses the mount's `recharge` / `partrecharge` texts from the `mounts` table.

## Notes
- The forest fight is decremented without checking it is above 0, so turns can go to -1.
- The 100 chance applies when the mount still has *more* than half its rounds, which looks inverted relative to the "recharge" purpose; the code is as written.
