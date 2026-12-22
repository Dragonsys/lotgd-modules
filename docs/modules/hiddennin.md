# Hidden Nin

`classic-lotgd/hiddennin.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** hokagevillage 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest encounter for veteran players that sells a map to the hidden village of the `hokagevillage` module for 100 gems. Shinobi Legends content (Hokage, Kazekage, Orochimaru).

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- Forest event, weight 20, only for players with 50+ dragon kills who do not yet have the `hasmap` pref of `hokagevillage`.
- A dark figure asks "Whom do you serve?":
  - **Hokage / Orochimaru / Kazekage / Mizukage** – he leaves; nothing happens.
  - **The player's own name** – he offers a map to the hokagevillage city for 100 gems (hard-coded). If the player has enough gems, "Buy the map" takes 100 gems and sets `hokagevillage`'s `hasmap` pref to 1.
  - **Take your leave** – 50% chance of +1 charm.

## Settings
| Setting | Description | Default |
|---|---|---|
| seen | Overall times seen (read but never updated) | 0 |

## Player preferences
None (writes `hasmap` of `hokagevillage`).

## Hooks
- Event hook `forest` – weight 20 if DK ≥ 50 and no map, else 0.

## Database & files
None.

## Notes
- The current `hokagevillage` code no longer checks `hasmap` (the map and DK checks there are commented out), so buying the map has no effect on travel; the 100 gems are effectively wasted.
- The "Buy the map" link points to `village.php?op=buy` although this is a forest event. It still works through `specialinc`, but the player ends up in the village.
- The buy step doesn't check the gem count again; it counts on the link only being offered when the player can pay.
