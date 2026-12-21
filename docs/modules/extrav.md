# Exhausted Traveller

`classic-lotgd/extrav.php` · **Category:** Forest Specials · **Version:** 0.66 · **Author:** Chris Vorndran
**Requires:** None
**Source:** extrav.zip from dragonprime-reborn.ca

## Summary
Forest and travel special: a traveller offers to swap his blanket-covered mount for yours, sight unseen. The price difference between the two mounts is settled in gold and gems.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Mount Swap](mountswap.md) (`mountswap`), replaces it: a new module for Resurrection Enhanced with the same idea, in [enhanced/mountswap/](../../enhanced/mountswap/README.md).

## What it does
- Event in the forest and on travel routes (weight 100 each). It only proceeds if the player has a mount, at least one mount is flagged as tradeable (`ist` mount pref, active, and – if `dkbase` – within the player's DK requirement), and a 1–100 roll is below `ch` (default 50). Otherwise a short "nothing here" text.
- **Trade**: a random tradeable mount is picked; if it differs from yours you get it and your old one leaves. The gold/gem cost difference × `mult` (default 0.66) is paid to you if your old mount was more expensive, otherwise taken from you (down to 0 if you cannot pay; you keep the new mount anyway). If the pick is your own mount, it was "a magician's trick" and nothing changes.
- **Depart**: you see what he was offering (another random pick).
- Admins flag tradeable mounts in the mount editor ("Exhausted Traveller Mount Prefs").

## Settings
| Setting | Description | Default |
|---|---|---|
| dkbase | Are tradeable mounts constrained by DK costs | 1 |
| mult | Rate at which trade-in is evaluated (0–1) | .66 |
| ch | Chance of encountering the traveller (1–100) | 50 |

## Player preferences
None.

Mount preferences (`prefs-mounts`):

| Preference | Description | Default |
|---|---|---|
| ist | Can this mount be carried by the Exhausted Traveller | 0 |

## Hooks
- Event hooks `travel` and `forest` – the encounter (chance 100 each).

## Database & files
Reads `mounts` and `module_objprefs`; sets `accounts.hashorse`.

## Notes
- The traded mount's buff is not applied; the old mount buff stays until the next new day.
- Each page picks a fresh random mount, so what "Depart" reveals is not necessarily what "Trade" would have given.
- The module defines no `dohook` function (it registers no hooks, so this is harmless).
