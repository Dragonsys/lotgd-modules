# Noob Lube

`improbable-island/modules/nooblube.php` · **Category:** General · **Version:** 2008-06-28 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A safety net for new players: when a low-level player with no dragon kills is killed in a fight, their favour is topped up so they can buy their way back to life at once. Small and almost stock-compatible, but it calls Improbable Island's `tutor_talk()` function.

## What it does
- On every battle defeat, if the player is still flagged alive and has 0 or fewer hitpoints, is below level `level` (default 10) and has 0 dragon kills, their favour (`deathpower`) is set to `lube` (default 100) whenever it is below 100.
- A tutor message is then shown telling the player they will be dragged to the "FailBoat" and can get the next boat back, and that this stops at level ten.
- Defeats where the player keeps hitpoints above 0 (e.g. training masters) and defeats while already dead are skipped.

## Settings
| Setting | Description | Default |
|---|---|---|
| level | Level (at 0 DK) from which the module stops helping | 10 |
| lube | Favour to set | 100 |

## Player preferences
None.

## Hooks
- `battle-defeat` – tops up favour and shows the tutor message.
- `newday` – registered but has no handler.

## Database & files
None.

## Notes
- `tutor_talk()` is not stock LotGD and is not defined anywhere in this repo copy; it comes from Improbable Island's tutor code. On a stock server, remove that call (or replace it with `output()`) and the module works as is.
- If `lube` is set above 100 it is only applied while favour is under 100; if set below 100 it can lower favour the player already had (e.g. 80 favour becomes 50).
- The message text hard-codes "level ten" regardless of the `level` setting.
