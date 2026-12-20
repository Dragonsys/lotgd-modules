# Alignment Modifications

`classic-lotgd/debt.php` · **Category:** Alignment · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** alignment 1.9
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds alignment (good/evil) and demeanor (lawful/chaotic) consequences to choices in several common events, and punishes bank debt at dragon kill for slayer-guild members. No interface of its own.

## What it does
Adjusts alignment/demeanor when the player picks certain options in other modules' events:

| Event module | Choice (`op`) | Alignment | Demeanor |
|---|---|---|---|
| distress | 1, 2 or 3 (help) | – | +5 |
| distress | no | – | −5 |
| abigail | shop | +2 | – |
| abigail | shout | – | −2 |
| fairy | give | +5 | +3 |
| fairy | dont | −3 | −5 |
| crazyaudrey | play | – | −2 |
| ladyerwin | kick | – | −4 |
| mrblack | kick | – | −2 |
| erosennin | disturb | +1 | +5 |
| erosennin | peek | −1 | −1 |

- **Dragon kill**: if `slayerguild` is active, the player has applied to it, and their bank balance is −500 or lower, they lose `debt` alignment and `chaotic` demeanor.

## Settings
| Setting | Description | Default |
|---|---|---|
| debt | Alignment points lost when in debt at DK | 7 |
| chaotic | Demeanor points lost when in debt at DK | 3 |

## Player preferences
None.

## Hooks
- `runevent_fairy`, `runevent_abigail`, `runevent_distress`, `runevent_crazyaudrey`, `runevent_ladyerwin`, `runevent_mrblack`, `runevent_erosennin` (priority 100) – core fires these before running each module's event; adjusts alignment/demeanor by `op`.
- `footer_crazyaudrey` (priority 100) – same for Crazy Audrey; core never fires a hook by that name, so it only works if crazyaudrey calls it itself.
- `dragonkilltext` – debt penalty.

## Database & files
Includes `modules/alignment/func.php`.

## Notes
- It expects the Shinobi Legends version of `modules/alignment/func.php`; the repo's copy defines `align()` but not `demeanor()`, so most hooks here would cause a fatal "undefined function" error. Copy the Shinobi Legends file before enabling.
- The changes key off the request's `op` value only, so they apply even if the event then refuses the action (e.g. Abigail "shop" without enough gems still gives +2 alignment).
- `erosennin` and `slayerguild` are Shinobi Legends modules.
